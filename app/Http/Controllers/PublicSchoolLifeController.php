<?php

namespace App\Http\Controllers;

use App\Models\WebsiteContent;
use App\Models\WebsiteContentCategory;
use App\Models\WebsiteContentMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicSchoolLifeController extends Controller
{
    public function index(Request $request): Response
    {
        $category = $request->string('category')->trim()->toString();
        $entries = WebsiteContent::query()
            ->with(['category:id,name,slug', 'featuredMedia'])
            ->where('content_type', WebsiteContent::TYPE_SCHOOL_LIFE)
            ->publiclyVisible()
            ->when($category !== '', fn ($query) => $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $category)))
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();
        $entries->setCollection($entries->getCollection()->map(fn (WebsiteContent $content): array => [
            'title' => $content->title,
            'slug' => $content->slug,
            'excerpt' => $content->excerpt,
            'published_at' => $content->published_at?->toIso8601String(),
            'published_label' => $content->published_at?->format('F j, Y'),
            'category' => $content->category ? ['name' => $content->category->name, 'slug' => $content->category->slug] : null,
            'featured_media' => $content->featuredMedia ? [
                'url' => route('school-life.media', $content->featuredMedia),
                'alt_text' => $content->featuredMedia->alt_text,
            ] : null,
        ]));

        $categories = WebsiteContentCategory::query()
            ->where('content_type', WebsiteContent::TYPE_SCHOOL_LIFE)
            ->whereHas('contents', fn ($query) => $query->publiclyVisible())
            ->withCount(['contents' => fn ($query) => $query->publiclyVisible()])
            ->orderBy('name')
            ->get(['id', 'name', 'slug'])
            ->map(fn (WebsiteContentCategory $item): array => [
                'name' => $item->name,
                'slug' => $item->slug,
                'count' => $item->contents_count,
            ]);

        return Inertia::render('public/SchoolLifeIndex', [
            'entries' => $entries,
            'categories' => $categories,
            'active_category' => $category === '' ? null : $category,
        ]);
    }

    public function show(string $slug): Response
    {
        $content = WebsiteContent::query()
            ->with(['category:id,name,slug', 'media'])
            ->where('content_type', WebsiteContent::TYPE_SCHOOL_LIFE)
            ->where('slug', $slug)
            ->publiclyVisible()
            ->firstOrFail();

        return Inertia::render('public/SchoolLifeShow', [
            'entry' => $this->entryPayload($content, false),
            'preview' => false,
        ]);
    }

    public function media(WebsiteContentMedia $media): StreamedResponse
    {
        $visible = WebsiteContent::query()
            ->whereKey($media->website_content_id)
            ->where('content_type', WebsiteContent::TYPE_SCHOOL_LIFE)
            ->publiclyVisible()
            ->exists();
        abort_unless($visible && Storage::disk($media->disk)->exists($media->path), 404);

        return Storage::disk($media->disk)->response($media->path, $media->original_name, [
            'Content-Type' => $media->mime_type,
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /** @return array<string, mixed> */
    public function entryPayload(WebsiteContent $content, bool $preview): array
    {
        return [
            'title' => $content->title,
            'slug' => $content->slug,
            'excerpt' => $content->excerpt,
            'body' => $content->body,
            'status' => $content->status,
            'published_at' => $content->published_at?->toIso8601String(),
            'published_label' => $content->published_at?->format('F j, Y'),
            'category' => $content->category ? ['name' => $content->category->name, 'slug' => $content->category->slug] : null,
            'media' => $content->media->map(fn (WebsiteContentMedia $media): array => [
                'id' => $media->id,
                'role' => $media->role,
                'url' => $preview ? route('staff.website.media.show', $media) : route('school-life.media', $media),
                'alt_text' => $media->alt_text,
            ])->values(),
        ];
    }
}
