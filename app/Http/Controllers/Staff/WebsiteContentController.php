<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicNewsEventsController;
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
    /** @var array<int, string> */
    private const TYPES = [WebsiteContent::TYPE_SCHOOL_LIFE, WebsiteContent::TYPE_NEWS, WebsiteContent::TYPE_EVENT];

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', WebsiteContent::class);
        $status = $request->string('status')->trim()->toString();
        $type = $this->validType($request->string('type')->toString());
        $contents = WebsiteContent::query()
            ->with('category:id,name')
            ->where('content_type', $type)
            ->when(in_array($status, [WebsiteContent::STATUS_DRAFT, WebsiteContent::STATUS_PUBLISHED, WebsiteContent::STATUS_ARCHIVED], true), fn ($query) => $query->where('status', $status))
            ->latest('updated_at')->paginate(20)->withQueryString();
        $contents->setCollection($contents->getCollection()->map(fn (WebsiteContent $content): array => [
            'id' => $content->id,
            'title' => $content->title,
            'slug' => $content->slug,
            'content_type' => $content->content_type,
            'status' => $content->status,
            'category' => $content->category?->name,
            'published_at' => $content->published_at?->toIso8601String(),
            'updated_at' => $content->updated_at?->toIso8601String(),
        ]));

        return Inertia::render('staff/website/Index', [
            'contents' => $contents,
            'active_type' => $type,
            'active_status' => $status === '' ? null : $status,
            'status' => $request->session()->get('status'),
        ]);
    }

    public function create(Request $request): Response
    {
        Gate::authorize('create', WebsiteContent::class);
        $type = $this->validType($request->string('type')->toString());

        return Inertia::render('staff/website/Editor', [
            'entry' => null,
            'content_type' => $type,
            'categories' => $this->categories($type),
            'events' => [],
            'status' => session('status'),
        ]);
    }

    public function store(Request $request, WebsitePublishingService $service): RedirectResponse
    {
        Gate::authorize('create', WebsiteContent::class);
        $request->validate(['content_type' => ['sometimes', 'string', Rule::in(self::TYPES)]]);
        $type = $this->validType($request->input('content_type'));
        $content = $service->create($request->user(), $this->contentData($request, $type));

        return to_route('staff.website.edit', $content)->with('status', 'Editorial draft created.');
    }

    public function edit(Request $request, WebsiteContent $content): Response
    {
        $this->ensureSupported($content);
        Gate::authorize('view', $content);
        $content->load(['category:id,name,slug', 'media']);

        return Inertia::render('staff/website/Editor', [
            'entry' => $this->editorPayload($content),
            'content_type' => $content->content_type,
            'categories' => $this->categories($content->content_type),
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
        $this->ensureSupported($content);
        Gate::authorize('update', $content);
        $service->update($request->user(), $content, $this->contentData($request, $content->content_type));

        return back()->with('status', 'Changes saved. The permanent URL was not changed.');
    }

    public function preview(WebsiteContent $content, PublicSchoolLifeController $schoolLife, PublicNewsEventsController $newsEvents): Response
    {
        $this->ensureSupported($content);
        Gate::authorize('view', $content);
        $content->load(['category:id,name,slug', 'media']);
        if ($content->content_type === WebsiteContent::TYPE_SCHOOL_LIFE) {
            return Inertia::render('public/SchoolLifeShow', [
                'entry' => $schoolLife->entryPayload($content, true),
                'preview' => true,
            ]);
        }

        return Inertia::render('public/NewsEventsShow', [
            'entry' => $newsEvents->entryPayload($content, true),
            'preview' => true,
        ]);
    }

    public function publish(Request $request, WebsiteContent $content, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSupported($content);
        Gate::authorize('publish', $content);
        if ($content->content_type === WebsiteContent::TYPE_EVENT && $content->event_starts_at === null) {
            return back()->withErrors(['event_starts_at' => 'Set and save an event date before publishing.']);
        }
        $service->publish($request->user(), $content);

        return back()->with('status', 'Entry published.');
    }

    public function unpublish(Request $request, WebsiteContent $content, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSupported($content);
        Gate::authorize('publish', $content);
        $service->unpublish($request->user(), $content);

        return back()->with('status', 'Entry returned to draft.');
    }

    public function archive(Request $request, WebsiteContent $content, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSupported($content);
        Gate::authorize('archive', $content);
        $type = $content->content_type;
        $service->archive($request->user(), $content);

        return to_route('staff.website.index', $type === WebsiteContent::TYPE_SCHOOL_LIFE ? [] : ['type' => $type])
            ->with('status', 'Entry archived.');
    }

    public function storeCategory(Request $request, WebsitePublishingService $service): RedirectResponse
    {
        Gate::authorize('create', WebsiteContent::class);
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:80'],
            'content_type' => ['nullable', Rule::in(self::TYPES)],
        ]);
        $service->createCategory((string) $data['name'], $this->validType($data['content_type'] ?? null));

        return back()->with('status', 'Category added.');
    }

    public function storeMedia(Request $request, WebsiteContent $content, WebsitePublishingService $service): RedirectResponse
    {
        $this->ensureSupported($content);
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
        $this->ensureSupported($content);
        Gate::authorize('update', $content);
        $service->removeMedia($request->user(), $content, $media);

        return back()->with('status', 'Media removed.');
    }

    /** @return array{title:string,excerpt:string|null,body:string,category_id:int|null,content_type:string,event_starts_at:string|null,event_ends_at:string|null,event_location:string|null} */
    private function contentData(Request $request, string $type): array
    {
        $isEvent = $type === WebsiteContent::TYPE_EVENT;
        $data = $request->validate([
            'content_type' => ['sometimes', 'string', Rule::in([$type])],
            'title' => ['required', 'string', 'min:5', 'max:180'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'min:10', 'max:50000'],
            'category_id' => ['nullable', 'integer', Rule::exists('website_content_categories', 'id')->where('content_type', $type)],
            'event_starts_at' => [$isEvent ? 'required' : 'nullable', 'date_format:Y-m-d\TH:i'],
            'event_ends_at' => ['nullable', 'date_format:Y-m-d\TH:i', 'after_or_equal:event_starts_at'],
            'event_location' => ['nullable', 'string', 'max:160'],
        ]);

        return [
            'title' => (string) $data['title'],
            'excerpt' => isset($data['excerpt']) ? (string) $data['excerpt'] : null,
            'body' => (string) $data['body'],
            'category_id' => isset($data['category_id']) ? (int) $data['category_id'] : null,
            'content_type' => $type,
            'event_starts_at' => $isEvent && isset($data['event_starts_at']) ? (string) $data['event_starts_at'] : null,
            'event_ends_at' => $isEvent && isset($data['event_ends_at']) ? (string) $data['event_ends_at'] : null,
            'event_location' => $isEvent && isset($data['event_location']) ? (string) $data['event_location'] : null,
        ];
    }

    /** @return array<int, array{id:int,name:string}> */
    private function categories(string $type): array
    {
        return WebsiteContentCategory::query()->where('content_type', $type)->orderBy('name')->get(['id', 'name'])->map(fn (WebsiteContentCategory $category): array => ['id' => $category->id, 'name' => $category->name])->all();
    }

    /** @return array<string, mixed> */
    private function editorPayload(WebsiteContent $content): array
    {
        return [
            'id' => $content->id,
            'content_type' => $content->content_type,
            'title' => $content->title,
            'slug' => $content->slug,
            'excerpt' => $content->excerpt,
            'body' => $content->body,
            'status' => $content->status,
            'category_id' => $content->category_id,
            'published_at' => $content->published_at?->toIso8601String(),
            'updated_at' => $content->updated_at?->toIso8601String(),
            'event_starts_at' => $content->event_starts_at?->timezone('Africa/Lagos')->format('Y-m-d\TH:i'),
            'event_ends_at' => $content->event_ends_at?->timezone('Africa/Lagos')->format('Y-m-d\TH:i'),
            'event_location' => $content->event_location,
            'media' => $content->media->map(fn (WebsiteContentMedia $media): array => [
                'id' => $media->id,
                'role' => $media->role,
                'url' => route('staff.website.media.show', $media),
                'alt_text' => $media->alt_text,
                'original_name' => $media->original_name,
            ])->values(),
        ];
    }

    private function ensureSupported(WebsiteContent $content): void
    {
        abort_unless(in_array($content->content_type, self::TYPES, true), 404);
    }

    private function validType(mixed $value): string
    {
        return is_string($value) && in_array($value, self::TYPES, true)
            ? $value
            : WebsiteContent::TYPE_SCHOOL_LIFE;
    }
}
