<?php

use App\Models\AdmissionsApplicantProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    RateLimiter::clear('keystone:applicant:register:'.hash('sha256', '127.0.0.1'));
});

function applicantInput(string $email = 'applicant@example.test'): array
{
    return [
        'name' => 'Example Guardian',
        'email' => $email,
        'password' => 'AnOriginalSafePassphrase2026!',
        'password_confirmation' => 'AnOriginalSafePassphrase2026!',
        'registration_intent' => 'admissions',
        'applicant_account_acknowledged' => true,
        // Attacker-controlled fields must NEVER become privileges.
        'role' => 'platform_administrator',
        'is_admin' => true,
        'can_issue_student_activations' => true,
    ];
}

it('renders the public Fortify registration route for applicants', function () {
    $this->get('/register')->assertOk();
});

it('creates only a limited admissions applicant account and dispatches registration', function () {
    Event::fake([Registered::class]);

    $this->post('/register', applicantInput())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('admissions.account'));

    $user = User::where('email', 'applicant@example.test')->firstOrFail();
    $this->assertAuthenticatedAs($user);
    $this->assertDatabaseHas('admissions_applicant_profiles', ['user_id' => $user->id]);
    $this->assertDatabaseCount('admissions_applicant_profiles', 1);
    expect($user->can_issue_student_activations)->toBeFalse();
    Event::assertDispatched(Registered::class);
});

it('sends the applicant an email verification notification', function () {
    Notification::fake();

    $this->post('/register', applicantInput('verify-me@example.test'))
        ->assertSessionHasNoErrors();

    $user = User::where('email', 'verify-me@example.test')->firstOrFail();
    Notification::assertSentTo($user, VerifyEmail::class);
});

it('rejects invalid and duplicate applicant details', function () {
    $this->post('/register', array_merge(applicantInput(), ['password' => 'short', 'password_confirmation' => 'short']))
        ->assertSessionHasErrors('password');

    $this->post('/register', applicantInput())->assertSessionHasNoErrors();
    // Fortify protects registration with guest middleware. End the first session
    // before attempting duplicate signup as a different visitor.
    $this->post('/logout');
    $this->post('/register', applicantInput())->assertSessionHasErrors('email');
    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseCount('admissions_applicant_profiles', 1);
});

it('rejects missing applicant intent and consent to account scope', function () {
    $invalid = applicantInput();
    unset($invalid['registration_intent']);
    $invalid['applicant_account_acknowledged'] = false;

    $this->post('/register', $invalid)->assertSessionHasErrors([
        'registration_intent',
        'applicant_account_acknowledged',
    ]);
    $this->assertDatabaseCount('users', 0);
});

it('prevents unauthenticated and unrelated accounts from entering admissions workspace', function () {
    $this->get('/admissions/account')->assertRedirect('/login');
    $unrelated = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($unrelated)->get('/admissions/account')->assertForbidden();
});

it('allows a verified applicant to view only their own admissions landing', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    AdmissionsApplicantProfile::create(['user_id' => $user->id]);

    $this->actingAs($user)->get('/admissions/account')->assertOk();
});

it('requires a real email verification before accessing the admissions workspace', function () {
    $user = User::factory()->create(['email_verified_at' => null]);
    AdmissionsApplicantProfile::create(['user_id' => $user->id]);

    $this->actingAs($user)->get('/admissions/account')
        ->assertRedirect(route('verification.notice'));
});
