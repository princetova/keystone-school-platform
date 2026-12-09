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

class PublicNewsEventsController extends Controller
{
    public function home(): Response
    {
        $stories = WebsiteContent::query()
            ->where('content_type', WebsiteContent::TYPE_NEWS)
            ->publiclyVisible()->with('category:id,name')
            ->latest('published_at')->limit(3)->get()
            ->map(fn (WebsiteContent $entry): array => [
                'id' => (string) $entry->id,
                'category' => $entry->category_id === null ? 'News' : $entry->category->name,
                'eyebrow' => 'KEYSTONE UPDATE',
                'title' => $entry->title,
                'summary' => $entry->excerpt ?? '',
                'url' => route('news.show', $entry->slug),
            ]);

        $events = WebsiteContent::query()
            ->where('content_type', WebsiteContent::TYPE_EVENT)
            ->publiclyVisible()
            ->whereNotNull('event_starts_at')
            ->where(function ($query): void {
                $query->where('event_starts_at', '>=', now())
                    ->orWhere('event_ends_at', '>=', now());
            })
            ->orderBy('event_starts_at')->limit(4)->get()
            ->map(fn (WebsiteContent $entry): array => [
                'id' => (string) $entry->id,
                'dateLabel' => $entry->event_starts_at?->timezone('Africa/Lagos')->format('d M Y'),
                'type' => 'SCHOOL EVENT',
                'title' => $entry->title,
                'note' => $entry->event_location ?: null,
                'url' => route('events.show', $entry->slug),
            ]);

        return Inertia::render('Welcome', [
            'newsStories' => $stories,
            'upcomingEvents' => $events,
        ]);
    }

    public function news(Request $request): Response
    {
        $category = $request->string('category')->trim()->toString();
        $entries = WebsiteContent::query()->with(['category:id,name,slug', 'featuredMedia'])
            ->where('content_type', WebsiteContent::TYPE_NEWS)
            ->publiclyVisible()
            ->when($category !== '', fn ($query) => $query->whereHas('category', fn ($cat) => $cat->where('slug', $category)))
            ->latest('published_at')->paginate(9)->withQueryString();
        $entries->setCollection($entries->getCollection()->map(fn (WebsiteContent $entry): array => $this->listingPayload($entry)));

        $categories = WebsiteContentCategory::query()
            ->where('content_type', WebsiteContent::TYPE_NEWS)
            ->whereHas('contents', fn ($query) => $query->publiclyVisible())
            ->withCount(['contents' => fn ($query) => $query->publiclyVisible()])
            ->orderBy('name')->get(['id', 'name', 'slug'])
            ->map(fn (WebsiteContentCategory $category): array => [
                'name' => $category->name,
                'slug' => $category->slug,
                'count' => $category->contents_count,
            ]);

        return Inertia::render('public/NewsEventsIndex', [
            'mode' => 'news', 'entries' => $entries, 'categories' => $categories,
            'active_category' => $category === '' ? null : $category,
            'active_view' => null,
        ]);
    }

    public function events(Request $request): Response
    {
        $view = $request->string('view')->toString() === 'past' ? 'past' : 'upcoming';
        $entries = WebsiteContent::query()->with(['category:id,name,slug', 'featuredMedia'])
            ->where('content_type', WebsiteContent::TYPE_EVENT)
            ->publiclyVisible()
            ->whereNotNull('event_starts_at')
            ->when($view === 'upcoming', fn ($query) => $query
                ->where(function ($eventQuery): void {
                    $eventQuery->where('event_starts_at', '>=', now())->orWhere('event_ends_at', '>=', now());
                })->orderBy('event_starts_at'), fn ($query) => $query
                ->where('event_starts_at', '<', now())
                ->where(function ($eventQuery): void {
                    $eventQuery->whereNull('event_ends_at')->orWhere('event_ends_at', '<', now());
                })->orderByDesc('event_starts_at'))
            ->paginate(9)->withQueryString();
        $entries->setCollection($entries->getCollection()->map(fn (WebsiteContent $entry): array => $this->listingPayload($entry)));

        return Inertia::render('public/NewsEventsIndex', [
            'mode' => 'events', 'entries' => $entries, 'categories' => [],
            'active_category' => null, 'active_view' => $view,
        ]);
    }

    public function showNews(string $slug): Response
    {
        return $this->show($slug, WebsiteContent::TYPE_NEWS);
    }

    public function showEvent(string $slug): Response
    {
        return $this->show($slug, WebsiteContent::TYPE_EVENT);
    }

    public function media(WebsiteContentMedia $media): StreamedResponse
    {
        $visible = WebsiteContent::query()
            ->whereKey($media->website_content_id)
            ->whereIn('content_type', [WebsiteContent::TYPE_NEWS, WebsiteContent::TYPE_EVENT])
            ->publiclyVisible()->exists();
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
            'content_type' => $content->content_type,
            'excerpt' => $content->excerpt,
            'body' => $content->body,
            'status' => $content->status,
            'published_at' => $content->published_at?->toIso8601String(),
            'published_label' => $content->published_at?->timezone('Africa/Lagos')->format('F j, Y'),
            'event_starts_at' => $content->event_starts_at?->toIso8601String(),
            'event_ends_at' => $content->event_ends_at?->toIso8601String(),
            'event_date_label' => $content->event_starts_at?->timezone('Africa/Lagos')->format('l, F j, Y · g:i A'),
            'event_end_label' => $content->event_ends_at?->timezone('Africa/Lagos')->format('l, F j, Y · g:i A'),
            'event_location' => $content->event_location,
            'category' => $content->category ? ['name' => $content->category->name, 'slug' => $content->category->slug] : null,
            'media' => $content->media->map(fn (WebsiteContentMedia $media): array => [
                'id' => $media->id,
                'role' => $media->role,
                'url' => $preview ? route('staff.website.media.show', $media) : route('news-events.media', $media),
                'alt_text' => $media->alt_text,
            ])->values(),
        ];
    }

    private function show(string $slug, string $type): Response
    {
        $content = WebsiteContent::query()->with(['category:id,name,slug', 'media'])
            ->where('content_type', $type)->where('slug', $slug)
            ->publiclyVisible()->firstOrFail();

        return Inertia::render('public/NewsEventsShow', [
            'entry' => $this->entryPayload($content, false),
            'preview' => false,
        ]);
    }

    /** @return array<string, mixed> */
    private function listingPayload(WebsiteContent $entry): array
    {
        return [
            'title' => $entry->title,
            'slug' => $entry->slug,
            'excerpt' => $entry->excerpt,
            'published_at' => $entry->published_at?->toIso8601String(),
            'published_label' => $entry->published_at?->timezone('Africa/Lagos')->format('F j, Y'),
            'event_starts_at' => $entry->event_starts_at?->toIso8601String(),
            'event_date_label' => $entry->event_starts_at?->timezone('Africa/Lagos')->format('D, j M Y · g:i A'),
            'event_location' => $entry->event_location,
            'category' => $entry->category ? ['name' => $entry->category->name, 'slug' => $entry->category->slug] : null,
            'featured_media' => $entry->featuredMedia ? [
                'url' => route('news-events.media', $entry->featuredMedia),
                'alt_text' => $entry->featuredMedia->alt_text,
            ] : null,
        ];
    }
}
