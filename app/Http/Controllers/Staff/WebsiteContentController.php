<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicSchoolLifeController;
use App\Models\WebsiteContent;
use App\Models\WebsiteContentCategory;
use App\Models\WebsiteContentEvent;
use App\Models\WebsiteContentMedia;
use App\Services\WebsitePublishingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WebsiteContentController extends Controller
{
    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', WebsiteContent::class);
        $status = $request->string('status')->trim()->toString();
        $contents = WebsiteContent::query()
            ->with('category:id,name')
            ->where('content_type', WebsiteContent::TYPE_SCHOOL_LIFE)
            ->when(in_array($status, [WebsiteContent::STATUS_DRAFT, WebsiteContent::STATUS_PUBLISHED, WebsiteContent::STATUS_ARCHIVED], true), fn ($query) => $query->where('status', $status))
            ->latest('updated_at')
            ->paginate(20)
            ->withQueryString();
        $contents->setCollection($contents->getCollection()->map(fn (WebsiteContent $content): array => [
            'id' => $content->id,
            'title' => $content->title,
            'slug' => $content->slug,
            'status' => $content->status,
            'category' => $content->category?->name,
            'published_at' => $content->published_at?->toIso8601String(),
            'updated_at' => $content->updated_at?->toIso8601String(),
        ]));

        return Inertia::render('staff/website/Index', [
            'contents' => $contents,
            'active_status' => $status === '' ? null : $status,
            'status' => $request->session()->get('status'),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', WebsiteContent::class);

        return Inertia::render('staff/website/Editor', [
            'entry' => null,
            'categories' => $this->categories(),
            'events' => [],
            'status' => session('status'),
        ]);
    }

    public function store(Request $request, WebsitePublishingService $service): RedirectResponse
    {
        Gate::authorize('create', WebsiteContent::class);
        $content = $service->create($request->user(), $this->contentData($request));

        return to_route('staff.website.edit', $content)->with('status', 'School Life draft created.');
    }

    public function edit(Request $request, WebsiteContent $content): Response
    {
        $this->ensureSchoolLife($content);
        Gate::authorize('view', $content);
        $content->load(['category:id,name,slug', 'media']);

        return Inertia::render('staff/website/Editor', [
            'entry' => $this->editorPayload($content),
            'categories' => $this->categories(),
            'events' => WebsiteContentEvent::query()->with('actor:id,name')->where('website_content_id', $content->id)->latest('created_at')->limit(30)->get()->map(fn (WebsiteContentEvent $event): array => [
                'action' => $event->action,
                'from_status' => $event->from_status,
                'to_status' => $event->to_status,
                'actor' => $event->actor?->name,
                'created_at' => $event->created_at->toIso8601String(),
            ]),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function update(Request $request, WebsiteContent $content, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSchoolLife($content);
        Gate::authorize('update', $content);
        $service->update($request->user(), $content, $this->contentData($request));

        return back()->with('status', 'Draft changes saved. The permanent URL was not changed.');
    }

    public function preview(WebsiteContent $content, PublicSchoolLifeController $public): Response
    {
        $this->ensureSchoolLife($content);
        Gate::authorize('view', $content);
        $content->load(['category:id,name,slug', 'media']);

        return Inertia::render('public/SchoolLifeShow', [
            'entry' => $public->entryPayload($content, true),
            'preview' => true,
        ]);
    }

    public function publish(Request $request, WebsiteContent $content, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSchoolLife($content);
        Gate::authorize('publish', $content);
        $service->publish($request->user(), $content);

        return back()->with('status', 'School Life entry published.');
    }

    public function unpublish(Request $request, WebsiteContent $content, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSchoolLife($content);
        Gate::authorize('publish', $content);
        $service->unpublish($request->user(), $content);

        return back()->with('status', 'School Life entry returned to draft.');
    }

    public function archive(Request $request, WebsiteContent $content, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSchoolLife($content);
        Gate::authorize('archive', $content);
        $service->archive($request->user(), $content);

        return to_route('staff.website.index')->with('status', 'School Life entry archived.');
    }

    public function storeCategory(Request $request, WebsitePublishingService $service): RedirectResponse
    {
        Gate::authorize('create', WebsiteContent::class);
        $data = $request->validate(['name' => ['required', 'string', 'min:2', 'max:80']]);
        $service->createCategory((string) $data['name']);

        return back()->with('status', 'Category added.');
    }

    public function storeMedia(Request $request, WebsiteContent $content, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSchoolLife($content);
        Gate::authorize('update', $content);
        $data = $request->validate([
            'role' => ['required', Rule::in([WebsiteContentMedia::ROLE_FEATURED, WebsiteContentMedia::ROLE_GALLERY])],
            'alt_text' => ['required', 'string', 'min:3', 'max:180'],
            'media' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:max_width=6000,max_height=6000'],
        ]);
        $file = $request->file('media');
        abort_unless($file instanceof UploadedFile, 422);
        $service->addMedia($request->user(), $content, $file, (string) $data['role'], (string) $data['alt_text']);

        return back()->with('status', 'Media uploaded to private editorial storage.');
    }

    public function showMedia(WebsiteContentMedia $media): StreamedResponse
    {
        $media->load('content');
        Gate::authorize('view', $media->content);
        abort_unless(Storage::disk($media->disk)->exists($media->path), 404);

        return Storage::disk($media->disk)->response($media->path, $media->original_name, [
            'Content-Type' => $media->mime_type,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroyMedia(Request $request, WebsiteContent $content, WebsiteContentMedia $media, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSchoolLife($content);
        Gate::authorize('update', $content);
        $service->removeMedia($request->user(), $content, $media);

        return back()->with('status', 'Media removed.');
    }

    /** @return array{title:string,excerpt:string|null,body:string,category_id:int|null} */
    private function contentData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:10', 'max:50000'],
            'category_id' => ['nullable', 'integer', Rule::exists('website_content_categories', 'id')->where('content_type', WebsiteContent::TYPE_SCHOOL_LIFE)],
        ]);

        return [
            'title' => (string) $data['title'],
            'excerpt' => isset($data['excerpt']) ? (string) $data['excerpt'] : null,
            'body' => (string) $data['body'],
            'category_id' => isset($data['category_id']) ? (int) $data['category_id'] : null,
        ];
    }

    /** @return array<int, array{id:int,name:string}> */
    private function categories(): array
    {
        return WebsiteContentCategory::query()->where('content_type', WebsiteContent::TYPE_SCHOOL_LIFE)->orderBy('name')->get(['id', 'name'])->map(fn (WebsiteContentCategory $category): array => ['id' => $category->id, 'name' => $category->name])->all();
    }

    /** @return array<string, mixed> */
    private function editorPayload(WebsiteContent $content): array
    {
        return [
            'id' => $content->id,
            'title' => $content->title,
            'slug' => $content->slug,
            'excerpt' => $content->excerpt,
            'body' => $content->body,
            'status' => $content->status,
            'category_id' => $content->category_id,
            'published_at' => $content->published_at?->toIso8601String(),
            'updated_at' => $content->updated_at?->toIso8601String(),
            'media' => $content->media->map(fn (WebsiteContentMedia $media): array => [
                'id' => $media->id,
                'role' => $media->role,
                'url' => route('staff.website.media.show', $media),
                'alt_text' => $media->alt_text,
                'original_name' => $media->original_name,
            ])->values(),
        ];
    }

    private function ensureSchoolLife(WebsiteContent $content): void
    {
        abort_unless($content->content_type === WebsiteContent::TYPE_SCHOOL_LIFE, 404);
    }
}
