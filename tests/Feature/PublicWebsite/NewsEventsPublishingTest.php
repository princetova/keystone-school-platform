<?php

use App\Models\User;
use App\Models\WebsiteContent;
use App\Models\WebsiteContentMedia;
use App\Services\WebsitePublishingService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function newsManager(): User
{
    $user = User::factory()->create(['email_verified_at' => now()]);
    $user->forceFill(['can_manage_website_content' => true])->save();

    return $user->fresh();
}

function editorialEntry(User $user, string $type, array $overrides = []): WebsiteContent
{
    return app(WebsitePublishingService::class)->create($user, array_merge([
        'title' => 'Verified Keystone community update',
        'excerpt' => 'An approved community announcement.',
        'body' => 'This official communication contains reviewed information from the school.',
        'category_id' => null,
        'content_type' => $type,
        'event_starts_at' => $type === WebsiteContent::TYPE_EVENT ? now()->timezone('Africa/Lagos')->addDay()->format('Y-m-d\TH:i') : null,
        'event_ends_at' => null,
        'event_location' => null,
    ], $overrides));
}

it('shows real news and event empty states and no imaginary homepage publications', function () {
    $this->get(route('news.index'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('public/NewsEventsIndex')->where('mode', 'news')->where('entries.total', 0));
    $this->get(route('events.index'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('public/NewsEventsIndex')->where('mode', 'events')->where('entries.total', 0));
    $this->get(route('home'))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('Welcome')->has('newsStories', 0)->has('upcomingEvents', 0));
});

it('allows authorized staff to create news while hiding drafts from public visitors', function () {
    $user = newsManager();
    $this->actingAs($user)->post(route('staff.website.store'), [
        'content_type' => WebsiteContent::TYPE_NEWS,
        'title' => 'Approved news from the school',
        'body' => 'This is a properly reviewed news story for the public website.',
    ])->assertSessionHasNoErrors();

    $entry = WebsiteContent::query()->sole();
    expect($entry->content_type)->toBe(WebsiteContent::TYPE_NEWS);
    $this->get(route('news.show', $entry->slug))->assertNotFound();
    $this->get(route('school-life.show', $entry->slug))->assertNotFound();
    $this->actingAs($user)->get(route('staff.website.preview', $entry))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('public/NewsEventsShow')->where('preview', true));
    $this->actingAs($user)->post(route('staff.website.publish', $entry))->assertSessionHasNoErrors();
    $this->get(route('news.show', $entry->slug))->assertOk();
    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
        ->has('newsStories', 1)->where('newsStories.0.title', $entry->title));
    $this->actingAs($user)->post(route('staff.website.unpublish', $entry))->assertSessionHasNoErrors();
    $this->get(route('news.show', $entry->slug))->assertNotFound();
});

it('validates event start and end and keeps event times in Africa Lagos', function () {
    $user = newsManager();
    $payload = [
        'content_type' => WebsiteContent::TYPE_EVENT,
        'title' => 'Keystone Community Gathering',
        'body' => 'Verified details will be published after staff review.',
        'event_starts_at' => '2026-12-02T09:00',
        'event_ends_at' => '2026-12-02T08:00',
    ];
    $this->actingAs($user)->post(route('staff.website.store'), $payload)->assertSessionHasErrors(['event_ends_at']);
    $this->actingAs($user)->post(route('staff.website.store'), array_diff_key($payload, ['event_starts_at' => true]))
        ->assertSessionHasErrors(['event_starts_at']);
    $payload['event_ends_at'] = '2026-12-02T10:00';
    $payload['event_location'] = 'School Assembly Area';
    $this->actingAs($user)->post(route('staff.website.store'), $payload)->assertSessionHasNoErrors();
    $entry = WebsiteContent::query()->sole();
    expect($entry->event_starts_at?->timezone('Africa/Lagos')->format('Y-m-d H:i'))->toBe('2026-12-02 09:00');
    $this->actingAs($user)->post(route('staff.website.publish', $entry))->assertSessionHasNoErrors();
    $this->get(route('events.show', $entry->slug))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('entry.event_location', 'School Assembly Area'));
});

it('separates event and news collections and preserves permanent URLs', function () {
    $manager = newsManager();
    $service = app(WebsitePublishingService::class);
    $news = editorialEntry($manager, WebsiteContent::TYPE_NEWS);
    $event = editorialEntry($manager, WebsiteContent::TYPE_EVENT);
    $service->publish($manager, $news);
    $service->publish($manager, $event);

    $this->get(route('news.index'))->assertInertia(fn (Assert $page) => $page->where('entries.total', 1));
    $this->get(route('events.index'))->assertInertia(fn (Assert $page) => $page->where('entries.total', 1));
    $this->get(route('events.show', $news->slug))->assertNotFound();
    $this->get(route('news.show', $event->slug))->assertNotFound();
    $this->get(route('school-life.index'))->assertInertia(fn (Assert $page) => $page->where('entries.total', 0));
});

it('filters news only by news categories', function () {
    $manager = newsManager();
    $service = app(WebsitePublishingService::class);
    $newsCategory = $service->createCategory('Announcements', WebsiteContent::TYPE_NEWS);
    $lifeCategory = $service->createCategory('Announcements', WebsiteContent::TYPE_SCHOOL_LIFE);
    expect($newsCategory->id)->not->toBe($lifeCategory->id);
    $news = editorialEntry($manager, WebsiteContent::TYPE_NEWS, ['category_id' => $newsCategory->id]);
    $service->publish($manager, $news);
    $this->get(route('news.index', ['category' => $newsCategory->slug]))
        ->assertInertia(fn (Assert $page) => $page->where('entries.total', 1));
    $this->actingAs($manager)->post(route('staff.website.store'), [
        'content_type' => WebsiteContent::TYPE_EVENT,
        'title' => 'Unauthorized cross-category event',
        'body' => 'A valid body that should not be created with a foreign category.',
        'category_id' => $newsCategory->id,
        'event_starts_at' => '2026-12-02T09:00',
    ])->assertSessionHasErrors(['category_id']);
});

it('requires explicit verified staff capability to manage every content type', function () {
    $ordinary = User::factory()->create(['email_verified_at' => now()]);
    $user = newsManager();
    $entry = editorialEntry($user, WebsiteContent::TYPE_NEWS);
    $this->actingAs($ordinary)->get(route('staff.website.index', ['type' => 'news']))->assertForbidden();
    $this->actingAs($ordinary)->post(route('staff.website.publish', $entry))->assertForbidden();
    $this->actingAs($user)->get(route('staff.website.index', ['type' => 'news']))->assertOk();
});

it('hides unpublished media and audit-preserves the news publishing lifecycle', function () {
    Storage::fake('local');
    $manager = newsManager();
    $service = app(WebsitePublishingService::class);
    $news = editorialEntry($manager, WebsiteContent::TYPE_NEWS);
    $media = $service->addMedia($manager, $news, UploadedFile::fake()->create('image.png', 12, 'image/png'), WebsiteContentMedia::ROLE_FEATURED, 'School reviewed image');
    $this->get(route('news-events.media', $media))->assertNotFound();
    $service->publish($manager, $news);
    $this->get(route('news-events.media', $media))->assertOk();
    $service->unpublish($manager, $news->fresh());
    $this->get(route('news-events.media', $media))->assertNotFound();
    expect($news->events()->count())->toBeGreaterThanOrEqual(4);
});

it('escapes plain-text news HTML on its public page', function () {
    $manager = newsManager();
    $entry = editorialEntry($manager, WebsiteContent::TYPE_NEWS, ['body' => '<img src=x onerror=alert(1)> This is displayed literally.']);
    app(WebsitePublishingService::class)->publish($manager, $entry);
    $this->get(route('news.show', $entry->slug))
        ->assertOk()->assertDontSee('<img src=x onerror=alert(1)>', false)
        ->assertInertia(fn (Assert $page) => $page->where('entry.body', '<img src=x onerror=alert(1)> This is displayed literally.'));
});
