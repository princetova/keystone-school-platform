<?php

use App\Models\User;
use App\Models\WebsiteContent;
use App\Services\WebsitePublishingService;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    config(['release.public_only' => true]);
});

it('serves the seven approved public destinations without changing their components', function (string $path) {
    $this->get($path)->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
})->with(['/', '/the-school', '/academics', '/school-life', '/admissions', '/news', '/alumni']);

it('closes private workflows before authentication or record lookup', function (string $path) {
    $this->get($path)->assertStatus(503)->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee('Private school services are not available');
})->with(['/login', '/register', '/student', '/parent', '/teacher', '/staff', '/admin', '/admissions/account', '/student/examinations/attempts/1', '/admin/finance', '/staff/website', '/student/activate/example', '/api/private']);

it('does not permit public account creation or examination writes', function () {
    $this->post('/register', ['email' => 'unapproved@example.test'])->assertStatus(503);
    $this->post('/student/examinations/attempts/1/submit')->assertStatus(503);
    expect(User::query()->count())->toBe(0);
});

it('does not bypass the boundary for an existing administrator', function () {
    $this->actingAs(User::factory()->create(['can_access_administrative_portal' => true]));
    $this->get('/admin')->assertStatus(503);
});

it('adds staging noindex without modifying the approved HTML', function () {
    config(['release.noindex' => true]);
    $this->get('/the-school')->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive');
});

it('keeps existing publishing visibility checks for public details and media', function () {
    $this->get('/news/not-published')->assertNotFound();
    $this->get('/news-events/media/999999')->assertNotFound();
    $this->get('/school-life/media/999999')->assertNotFound();
});

it('reads genuinely published CMS content while keeping the management surface closed', function () {
    $publisher = User::factory()->create(['can_manage_website_content' => true]);
    $service = app(WebsitePublishingService::class);
    $entry = $service->create($publisher, [
        'content_type' => WebsiteContent::TYPE_NEWS,
        'title' => 'Synthetic release visibility check',
        'body' => 'A fictional unit-test record, never production content.',
    ]);
    $this->get('/news/'.$entry->slug)->assertNotFound();
    $service->publish($publisher, $entry);
    $this->get('/news/'.$entry->slug)->assertOk();
    $this->get('/')->assertInertia(fn (Assert $page) => $page->has('newsStories', 1));
    $this->actingAs($publisher)->get('/staff/website')->assertStatus(503);
    $service->unpublish($publisher, $entry->fresh());
    $this->get('/news/'.$entry->slug)->assertNotFound();
});

it('preserves normal authenticated functionality when the release boundary is disabled', function () {
    config(['release.public_only' => false]);
    $this->get('/login')->assertOk();
    $this->get('/student')->assertRedirect('/login');
});
