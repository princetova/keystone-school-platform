<?php

use App\Models\StudentActivationCredential;
use App\Models\StudentRecord;
use App\Models\User;
use App\Notifications\StudentActivationInvitation;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\RateLimiter;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    Notification::fake();
    Log::spy();
});

function activationIssuer(): User
{
    return User::factory()->create([
        'email_verified_at' => now(),
        'can_issue_student_activations' => true,
    ]);
}

/** @return array{token: string, record: StudentRecord} */
function issueStudentInvitation(
    $test,
    User $issuer,
    string $email = 'student@example.test',
    string $section = 'junior',
    int $admissionYear = 2026,
    string $firstName = 'Example',
    string $lastName = 'Student',
    string $parentPhone = '08012345678',
): array {
    $test->actingAs($issuer)->post('/staff/student-activations', [
        'first_name' => $firstName,
        'last_name' => $lastName,
        'admission_section' => $section,
        'admission_year' => $admissionYear,
        'parent_registered_phone' => $parentPhone,
        'student_email' => $email,
    ])->assertSessionHasNoErrors()->assertRedirect('/staff/student-activations');

    $token = null;
    Notification::assertSentOnDemand(
        StudentActivationInvitation::class,
        function (StudentActivationInvitation $notification, array $channels, AnonymousNotifiable $notifiable) use (&$token, $email): bool {
            if ($notifiable->routeNotificationFor('mail') !== $email) {
                return false;
            }

            $token = $notification->token;

            return in_array('mail', $channels, true);
        },
    );

    expect($token)->toBeString()->toHaveLength(64);

    return [
        'token' => $token,
        'record' => StudentRecord::query()->where('email', $email)->firstOrFail(),
    ];
}

/** @return array<string, string> */
function activationPayload(StudentRecord $record, ?string $email = null): array
{
    return [
        'first_name' => (string) $record->first_name,
        'last_name' => (string) $record->last_name,
        'registration_number' => (string) $record->registration_number,
        'parent_registered_phone' => (string) $record->parent_registered_phone,
        'email' => $email ?? $record->email,
        'password' => 'AStudentSafePassphrase2026!',
        'password_confirmation' => 'AStudentSafePassphrase2026!',
    ];
}

it('issues permanent junior and senior registration numbers from separate database sequences', function () {
    $issuer = activationIssuer();
    $juniorOne = issueStudentInvitation($this, $issuer);
    $juniorTwo = issueStudentInvitation($this, $issuer, 'junior.two@example.test');
    $seniorOne = issueStudentInvitation($this, $issuer, 'senior.one@example.test', 'senior');

    expect($juniorOne['record']->registration_number)->toBe('KS/KJ/26/0001')
        ->and($juniorTwo['record']->registration_number)->toBe('KS/KJ/26/0002')
        ->and($seniorOne['record']->registration_number)->toBe('KS/KS/26/0001')
        ->and($juniorOne['record']->admission_year)->toBe(2026)
        ->and($juniorOne['record']->student_reference)->toBe('KS/KJ/26/0001');

    $this->assertDatabaseHas('student_registration_sequences', [
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'last_sequence' => 2,
    ]);
});

it('allows only an authorized verified account to issue a one-time invitation', function () {
    $issuer = activationIssuer();
    ['token' => $token, 'record' => $record] = issueStudentInvitation($this, $issuer);
    $credential = StudentActivationCredential::where('student_record_id', $record->id)->firstOrFail();

    expect($record->verified_by_user_id)->toBe($issuer->id)
        ->and($record->verified_at)->not->toBeNull()
        ->and($record->parent_registered_phone)->toBe('08012345678')
        ->and($credential->token_hash)->toBe(hash('sha256', $token))
        ->and($credential->token_hash)->not->toContain($token)
        ->and($credential->expires_at->isFuture())->toBeTrue();

    $this->assertDatabaseHas('student_security_events', [
        'student_record_id' => $record->id,
        'actor_user_id' => $issuer->id,
        'event_type' => 'activation_invitation_issued',
    ]);
});

it('activates the identity-matched record once and enters the student workspace', function () {
    ['token' => $token, 'record' => $record] = issueStudentInvitation($this, activationIssuer());
    $this->post('/logout');

    $this->get('/student/activate/'.$token)
        ->assertOk()
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertInertia(fn (Assert $page) => $page
            ->component('student/Activation')
            ->where('state', 'valid')
            ->where('student.maskedEmail', 's••••••@example.test')
            ->missing('student.registration_number')
            ->missing('student.name'));

    $this->post('/student/activate/'.$token, activationPayload($record))
        ->assertSessionHasNoErrors()
        ->assertRedirect('/student');

    $user = User::where('email', 'student@example.test')->firstOrFail();
    $record->refresh();
    expect($record->user_id)->toBe($user->id)
        ->and($record->activated_at)->not->toBeNull()
        ->and($user->name)->toBe('Example Student')
        ->and($user->hasVerifiedEmail())->toBeTrue()
        ->and($user->can_issue_student_activations)->toBeFalse()
        ->and(Hash::check('AStudentSafePassphrase2026!', $user->password))->toBeTrue();

    $this->assertAuthenticatedAs($user);
    $this->get('/student')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('student/PortalEntry')
        ->where('student.first_name', 'Example')
        ->where('student.registration_number', 'KS/KJ/26/0001')
        ->where('student.admission_section', 'junior')
        ->where('student.admission_year', 2026)
        ->missing('student.parent_registered_phone'));
});

it('rejects malformed registration numbers and invalid or mismatched guardian information', function () {
    ['token' => $token, 'record' => $record] = issueStudentInvitation($this, activationIssuer());
    $this->post('/logout');

    $malformed = activationPayload($record);
    $malformed['registration_number'] = 'KBS-2026-1';
    $this->post('/student/activate/'.$token, $malformed)
        ->assertSessionHasErrors('registration_number');

    $invalidPhone = activationPayload($record);
    $invalidPhone['parent_registered_phone'] = '8012345678';
    $this->post('/student/activate/'.$token, $invalidPhone)
        ->assertSessionHasErrors('parent_registered_phone');

    $wrongGuardian = activationPayload($record);
    $wrongGuardian['parent_registered_phone'] = '08099999999';
    $this->post('/student/activate/'.$token, $wrongGuardian)
        ->assertSessionHasErrors('parent_registered_phone');

    $this->assertDatabaseHas('student_security_events', ['event_type' => 'activation_identity_mismatch_blocked']);
    expect($record->fresh()->user_id)->toBeNull();
});

it('shows and enforces the expired credential state', function () {
    ['token' => $token, 'record' => $record] = issueStudentInvitation($this, activationIssuer());
    $this->post('/logout');
    StudentActivationCredential::query()->update(['expires_at' => now()->subMinute()]);

    $this->get('/student/activate/'.$token)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('state', 'expired'));
    $this->post('/student/activate/'.$token, activationPayload($record))
        ->assertSessionHasErrors('credential');

    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseHas('student_security_events', ['event_type' => 'activation_expired_credential_blocked']);
});

it('blocks invalid and reused credentials without creating another account', function () {
    $invalidRecord = new StudentRecord([
        'first_name' => 'Example',
        'last_name' => 'Student',
        'registration_number' => 'KS/KJ/26/0001',
        'parent_registered_phone' => '08012345678',
        'email' => 'student@example.test',
    ]);
    $this->get('/student/activate/not-a-real-credential')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('state', 'invalid'));
    $this->post('/student/activate/not-a-real-credential', activationPayload($invalidRecord))
        ->assertSessionHasErrors('credential');

    ['token' => $token, 'record' => $record] = issueStudentInvitation($this, activationIssuer(), 'second.student@example.test');
    $this->post('/logout');
    $this->post('/student/activate/'.$token, activationPayload($record))
        ->assertRedirect('/student');
    $this->post('/logout');

    $this->get('/student/activate/'.$token)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('state', 'used'));
    $this->post('/student/activate/'.$token, activationPayload($record))
        ->assertSessionHasErrors('credential');

    expect(User::where('email', 'second.student@example.test')->count())->toBe(1);
});

it('rejects a mismatched name and an email already owned by another account', function () {
    ['token' => $token, 'record' => $record] = issueStudentInvitation($this, activationIssuer());
    $this->post('/logout');

    $wrongName = activationPayload($record);
    $wrongName['first_name'] = 'Wrong';
    $this->post('/student/activate/'.$token, $wrongName)->assertSessionHasErrors('first_name');

    User::factory()->create(['email' => 'student@example.test']);
    $this->post('/student/activate/'.$token, activationPayload($record))
        ->assertSessionHasErrors('email');
    expect($record->fresh()->user_id)->toBeNull();
});

it('reissues for the same verified record without changing its permanent registration number', function () {
    $issuer = activationIssuer();
    $first = issueStudentInvitation($this, $issuer);
    Notification::fake();
    $second = issueStudentInvitation($this, $issuer);

    expect($second['token'])->not->toBe($first['token'])
        ->and($second['record']->registration_number)->toBe($first['record']->registration_number)
        ->and(StudentRecord::count())->toBe(1)
        ->and($second['record']->activationCredentials()->count())->toBe(2)
        ->and($second['record']->activationCredentials()->whereNotNull('revoked_at')->count())->toBe(1);

    $this->post('/logout');
    $this->post('/student/activate/'.$first['token'], activationPayload($first['record']))
        ->assertSessionHasErrors('credential');
    $this->post('/student/activate/'.$second['token'], activationPayload($second['record']))
        ->assertRedirect('/student');
});

it('logs a student in through Fortify with registration number and password', function () {
    ['token' => $token, 'record' => $record] = issueStudentInvitation($this, activationIssuer());
    $this->post('/logout');
    $this->post('/student/activate/'.$token, activationPayload($record))->assertRedirect('/student');
    $this->post('/logout');

    $this->post('/login', [
        'email' => strtolower((string) $record->registration_number),
        'password' => 'AStudentSafePassphrase2026!',
    ])->assertSessionHasNoErrors()->assertRedirect('/student');
    $this->assertAuthenticated();

    $this->post('/logout');
    $this->post('/login', ['email' => $record->registration_number])
        ->assertSessionHasErrors('password');
    $this->assertGuest();
});

it('rate limits repeated activation attempts without exposing a raw token', function () {
    $token = 'A'.str_repeat('b', 63);
    $key = 'keystone:student-activation:'.hash('sha256', $token.'|127.0.0.1');
    RateLimiter::clear($key);
    for ($attempt = 0; $attempt < 5; $attempt++) {
        RateLimiter::hit($key, 900);
    }

    $record = new StudentRecord([
        'first_name' => 'Example',
        'last_name' => 'Student',
        'registration_number' => 'KS/KJ/26/0001',
        'parent_registered_phone' => '08012345678',
        'email' => 'student@example.test',
    ]);
    $this->post('/student/activate/'.$token, activationPayload($record))
        ->assertSessionHasErrors('credential');
    $this->assertDatabaseCount('users', 0);
});
