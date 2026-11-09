<?php

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use App\Models\WebsiteContent;
use App\Models\WebsiteContentCategory;
use App\Models\WebsiteContentMedia;
use App\Services\WebsitePublishingService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function websiteManager(bool $verified = true): User
{
    $user = User::factory()->create(['email_verified_at' => $verified ? now() : null]);
    $user->forceFill(['can_manage_website_content' => true])->save();

    return $user->fresh();
}

function schoolLifeDraft(User $actor, array $overrides = []): WebsiteContent
{
    return app(WebsitePublishingService::class)->create($actor, array_merge([
        'title' => 'A verified School Life story',
        'excerpt' => 'A factual introduction approved for publication.',
        'body' => 'This is verified editorial content prepared by authorized school staff.',
        'category_id' => null,
    ], $overrides));
}

it('serves the public School Life listing with an honest empty state', function () {
    $this->get(route('school-life.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/SchoolLifeIndex')
            ->where('entries.total', 0)
            ->has('categories', 0));
});

it('keeps draft unpublished and archived entries private', function () {
    $manager = websiteManager();
    $service = app(WebsitePublishingService::class);
    $draft = schoolLifeDraft($manager);

    $this->get(route('school-life.show', $draft->slug))->assertNotFound();
    $service->publish($manager, $draft);
    $this->get(route('school-life.show', $draft->slug))->assertOk();
    $service->unpublish($manager, $draft->fresh());
    $this->get(route('school-life.show', $draft->slug))->assertNotFound();
    $service->publish($manager, $draft->fresh());
    $service->archive($manager, $draft->fresh());
    $this->get(route('school-life.show', $draft->slug))->assertNotFound();
});

it('publishes database-backed categorized stories and paginates them', function () {
    $manager = websiteManager();
    $service = app(WebsitePublishingService::class);
    $category = $service->createCategory('Community');

    foreach (range(1, 11) as $number) {
        $entry = schoolLifeDraft($manager, [
            'title' => "Verified community story {$number}",
            'category_id' => $category->id,
        ]);
        $service->publish($manager, $entry);
    }

    $this->get(route('school-life.index', ['category' => $category->slug]))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('entries.total', 11)
            ->has('entries.data', 9)
            ->where('categories.0.name', 'Community'));
});

it('requires verified explicitly authorized staff for website management', function () {
    $ordinary = User::factory()->create();
    $unverifiedManager = websiteManager(false);

    $this->actingAs($ordinary)->get(route('staff.website.index'))->assertForbidden();
    $this->actingAs($unverifiedManager)->get(route('staff.website.index'))->assertRedirect();
    $this->actingAs(websiteManager())->get(route('staff.website.index'))->assertOk();
});

it('creates updates previews publishes unpublishes and archives through protected routes', function () {
    $manager = websiteManager();
    $category = WebsiteContentCategory::query()->create([
        'content_type' => WebsiteContent::TYPE_SCHOOL_LIFE,
        'name' => 'Activities',
        'slug' => 'activities',
    ]);

    $this->actingAs($manager)->post(route('staff.website.store'), [
        'title' => 'Authorized editorial story',
        'excerpt' => 'Reviewed information for the public listing.',
        'body' => 'A complete factual story entered by an authorized member of staff.',
        'category_id' => $category->id,
    ])->assertRedirect();

    $content = WebsiteContent::query()->sole();
    $originalSlug = $content->slug;
    $this->actingAs($manager)->put(route('staff.website.update', $content), [
        'title' => 'Updated authorized editorial story',
        'excerpt' => 'Updated factual introduction.',
        'body' => 'The revised factual body remains escaped plain text for safe publication.',
        'category_id' => $category->id,
    ])->assertSessionHasNoErrors();
    expect($content->fresh()->slug)->toBe($originalSlug);

    $this->actingAs($manager)->get(route('staff.website.preview', $content))->assertOk();
    $this->actingAs($manager)->post(route('staff.website.publish', $content))->assertSessionHasNoErrors();
    $this->get(route('school-life.show', $originalSlug))->assertOk();
    $this->actingAs($manager)->post(route('staff.website.unpublish', $content))->assertSessionHasNoErrors();
    $this->get(route('school-life.show', $originalSlug))->assertNotFound();
    $this->actingAs($manager)->post(route('staff.website.archive', $content))->assertRedirect(route('staff.website.index'));

    expect($content->fresh()->status)->toBe(WebsiteContent::STATUS_ARCHIVED)
        ->and($content->events()->count())->toBeGreaterThanOrEqual(5);
});

it('validates editorial content and rejects a category from another content type', function () {
    $manager = websiteManager();
    $newsCategory = WebsiteContentCategory::query()->create(['content_type' => WebsiteContent::TYPE_NEWS, 'name' => 'News', 'slug' => 'news']);

    $this->actingAs($manager)->post(route('staff.website.store'), [
        'title' => 'No',
        'body' => 'short',
        'category_id' => $newsCategory->id,
    ])->assertSessionHasErrors(['title', 'body', 'category_id']);
});

it('stores draft media privately and exposes it only after publication', function () {
    Storage::fake('local');
    $manager = websiteManager();
    $content = schoolLifeDraft($manager);
    $media = app(WebsitePublishingService::class)->addMedia(
        $manager,
        $content,
        UploadedFile::fake()->create('approved-campus.png', 12, 'image/png'),
        WebsiteContentMedia::ROLE_FEATURED,
        'Approved view accompanying the verified story',
    );

    Storage::disk('local')->assertExists($media->path);
    $this->get(route('school-life.media', $media))->assertNotFound();
    $this->actingAs($manager)->get(route('staff.website.media.show', $media))->assertOk();

    app(WebsitePublishingService::class)->publish($manager, $content);
    $this->get(route('school-life.media', $media))->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
});

it('rejects unsupported media and invalid alternative text', function () {
    Storage::fake('local');
    $manager = websiteManager();
    $content = schoolLifeDraft($manager);

    $this->actingAs($manager)->post(route('staff.website.media.store', $content), [
        'role' => 'featured',
        'alt_text' => 'x',
        'media' => UploadedFile::fake()->create('unsafe.svg', 10, 'image/svg+xml'),
    ])->assertSessionHasErrors(['alt_text', 'media']);
});

it('renders editorial bodies as escaped data rather than executable markup', function () {
    $manager = websiteManager();
    $content = schoolLifeDraft($manager, ['body' => '<script>alert("unsafe")</script> This remains plain text.']);
    app(WebsitePublishingService::class)->publish($manager, $content);

    $this->get(route('school-life.show', $content->slug))
        ->assertOk()
        ->assertDontSee('<script>alert("unsafe")</script>', false)
        ->assertInertia(fn (Assert $page) => $page->where('entry.body', '<script>alert("unsafe")</script> This remains plain text.'));
});

it('never grants website management through public applicant registration', function () {
    RateLimiter::clear('keystone:applicant:register:'.hash('sha256', '127.0.0.1'));
    $user = app(CreateNewUser::class)->create([
        'name' => 'Public Applicant',
        'email' => 'public.website@example.test',
        'password' => 'A-secure-applicant-password-2026!',
        'password_confirmation' => 'A-secure-applicant-password-2026!',
        'registration_intent' => 'admissions',
        'applicant_account_acknowledged' => true,
        'can_manage_website_content' => true,
    ]);

    expect($user->fresh()->can_manage_website_content)->toBeFalse();
});
