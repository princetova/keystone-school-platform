<?php

use App\Models\TeacherActivationCredential;
use App\Models\TeacherRecord;
use App\Models\User;
use App\Notifications\TeacherActivationInvitation;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    Notification::fake();
    Log::spy();
});

function teacherProvisioningUser(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'email_verified_at' => now(),
        'can_provision_teacher_accounts' => true,
        'can_manage_teaching_assignments' => false,
    ], $attributes));
}

/** @return array{token: string, record: TeacherRecord} */
function issueTeacherInvitation($test, User $issuer, string $email = 'teacher@example.test'): array
{
    $test->actingAs($issuer)->post('/staff/teachers', [
        'first_name' => 'Adaeze',
        'last_name' => 'Okafor',
        'teacher_email' => $email,
    ])->assertSessionHasNoErrors()->assertRedirect('/staff/teachers');

    $token = null;
    Notification::assertSentOnDemand(
        TeacherActivationInvitation::class,
        function (TeacherActivationInvitation $notification, array $channels, AnonymousNotifiable $notifiable) use (&$token, $email): bool {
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
        'record' => TeacherRecord::query()->where('email', $email)->firstOrFail(),
    ];
}

/** @return array<string, string> */
function teacherActivationPayload(TeacherRecord $record): array
{
    return [
        'first_name' => $record->first_name,
        'last_name' => $record->last_name,
        'email' => $record->email,
        'password' => 'ATeacherSafePassphrase2026!',
        'password_confirmation' => 'ATeacherSafePassphrase2026!',
    ];
}

it('protects teacher administration and does not allow public registration to grant staff authority', function () {
    $this->get('/staff/teachers')->assertRedirect('/login');
    $this->post('/staff/teachers', [])->assertRedirect('/login');

    $unauthorized = User::factory()->create([
        'can_provision_teacher_accounts' => false,
        'can_manage_teaching_assignments' => false,
    ]);
    $this->actingAs($unauthorized)->get('/staff/teachers')->assertForbidden();
    $this->actingAs($unauthorized)->post('/staff/teachers', [])->assertForbidden();

    $unverified = teacherProvisioningUser(['email_verified_at' => null]);
    $this->actingAs($unverified)->get('/staff/teachers')
        ->assertRedirect(route('verification.notice'));

    $this->post('/logout');
    $this->post(route('register.store'), [
        'name' => 'Public Applicant',
        'email' => 'public.teacher.claim@example.test',
        'password' => 'A-secure-applicant-password-2026!',
        'password_confirmation' => 'A-secure-applicant-password-2026!',
        'registration_intent' => 'admissions',
        'applicant_account_acknowledged' => true,
        'can_provision_teacher_accounts' => true,
        'can_manage_teaching_assignments' => true,
        'can_manage_academic_enrollment' => true,
    ])->assertRedirect(route('admissions.account'));

    $applicant = User::query()->where('email', 'public.teacher.claim@example.test')->firstOrFail();
    expect($applicant->can_provision_teacher_accounts)->toBeFalse()
        ->and($applicant->can_manage_teaching_assignments)->toBeFalse()
        ->and($applicant->can_manage_academic_enrollment)->toBeFalse()
        ->and(TeacherRecord::query()->where('email', $applicant->email)->exists())->toBeFalse();
});

it('allows only an authorized verified account to issue a hashed one-time teacher invitation', function () {
    $issuer = teacherProvisioningUser();
    ['token' => $token, 'record' => $record] = issueTeacherInvitation($this, $issuer);
    $credential = TeacherActivationCredential::query()->where('teacher_record_id', $record->id)->firstOrFail();

    expect($record->verified_by_user_id)->toBe($issuer->id)
        ->and($record->verified_at)->not->toBeNull()
        ->and($credential->token_hash)->toBe(hash('sha256', $token))
        ->and($credential->token_hash)->not->toContain($token)
        ->and($credential->expires_at->isFuture())->toBeTrue();

    $this->assertDatabaseHas('teacher_security_events', [
        'teacher_record_id' => $record->id,
        'actor_user_id' => $issuer->id,
        'event_type' => 'activation_invitation_issued',
    ]);
});

it('activates an identity-matched teacher once with no management privileges', function () {
    ['token' => $token, 'record' => $record] = issueTeacherInvitation($this, teacherProvisioningUser());
    $this->post('/logout');

    $this->get('/teacher/activate/'.$token)
        ->assertOk()
        ->assertHeader('Cache-Control', 'no-store, private')
        ->assertInertia(fn (Assert $page) => $page
            ->component('teacher/Activation')
            ->where('state', 'valid')
            ->where('teacher.masked_email', 't••••••@example.test')
            ->missing('teacher.email')
            ->missing('teacher.name'));

    $this->post('/teacher/activate/'.$token, teacherActivationPayload($record))
        ->assertSessionHasNoErrors()
        ->assertRedirect('/teacher');

    $teacher = User::query()->where('email', $record->email)->firstOrFail();
    $record->refresh();
    expect($record->user_id)->toBe($teacher->id)
        ->and($record->activated_at)->not->toBeNull()
        ->and($teacher->name)->toBe('Adaeze Okafor')
        ->and($teacher->hasVerifiedEmail())->toBeTrue()
        ->and($teacher->can_issue_student_activations)->toBeFalse()
        ->and($teacher->can_manage_academic_enrollment)->toBeFalse()
        ->and($teacher->can_provision_teacher_accounts)->toBeFalse()
        ->and($teacher->can_manage_teaching_assignments)->toBeFalse()
        ->and(Hash::check('ATeacherSafePassphrase2026!', $teacher->password))->toBeTrue();

    $this->assertAuthenticatedAs($teacher);
    $this->get('/teacher')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('teacher/Dashboard')
        ->where('teacher.first_name', 'Adaeze')
        ->where('teacher.email', 'teacher@example.test')
        ->where('assignments', [])
        ->where('classes', []));
    $this->get('/staff/academics')->assertForbidden();
    $this->get('/staff/teachers')->assertForbidden();
});

it('rejects invalid expired reused and identity-mismatched teacher credentials', function () {
    $payloadRecord = new TeacherRecord([
        'first_name' => 'Adaeze',
        'last_name' => 'Okafor',
        'email' => 'teacher@example.test',
    ]);
    $this->get('/teacher/activate/not-a-real-token')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('state', 'invalid'));
    $this->post('/teacher/activate/not-a-real-token', teacherActivationPayload($payloadRecord))
        ->assertSessionHasErrors('credential');

    ['token' => $expiredToken, 'record' => $expiredRecord] = issueTeacherInvitation(
        $this,
        teacherProvisioningUser(),
        'expired.teacher@example.test',
    );
    $this->post('/logout');
    TeacherActivationCredential::query()->where('teacher_record_id', $expiredRecord->id)
        ->update(['expires_at' => now()->subMinute()]);
    $this->get('/teacher/activate/'.$expiredToken)
        ->assertInertia(fn (Assert $page) => $page->where('state', 'expired'));
    $this->post('/teacher/activate/'.$expiredToken, teacherActivationPayload($expiredRecord))
        ->assertSessionHasErrors('credential');

    ['token' => $validToken, 'record' => $validRecord] = issueTeacherInvitation(
        $this,
        teacherProvisioningUser(),
        'second.teacher@example.test',
    );
    $this->post('/logout');
    $wrongName = teacherActivationPayload($validRecord);
    $wrongName['first_name'] = 'Wrong';
    $this->post('/teacher/activate/'.$validToken, $wrongName)->assertSessionHasErrors('first_name');
    $this->post('/teacher/activate/'.$validToken, teacherActivationPayload($validRecord))
        ->assertRedirect('/teacher');
    $this->post('/logout');
    $this->get('/teacher/activate/'.$validToken)
        ->assertInertia(fn (Assert $page) => $page->where('state', 'used'));
    $this->post('/teacher/activate/'.$validToken, teacherActivationPayload($validRecord))
        ->assertSessionHasErrors('credential');

    expect(User::query()->where('email', 'second.teacher@example.test')->count())->toBe(1);
    $this->assertDatabaseHas('teacher_security_events', ['event_type' => 'activation_expired_credential_blocked']);
    $this->assertDatabaseHas('teacher_security_events', ['event_type' => 'activation_identity_mismatch_blocked']);
    $this->assertDatabaseHas('teacher_security_events', ['event_type' => 'activation_reuse_blocked']);
});

it('reissues an unused invitation without creating a duplicate teacher identity', function () {
    $issuer = teacherProvisioningUser();
    $first = issueTeacherInvitation($this, $issuer);
    Notification::fake();
    $second = issueTeacherInvitation($this, $issuer);

    expect($second['token'])->not->toBe($first['token'])
        ->and(TeacherRecord::query()->count())->toBe(1)
        ->and($second['record']->activationCredentials()->count())->toBe(2)
        ->and($second['record']->activationCredentials()->whereNotNull('revoked_at')->count())->toBe(1);

    $this->post('/logout');
    $this->post('/teacher/activate/'.$first['token'], teacherActivationPayload($first['record']))
        ->assertSessionHasErrors('credential');
    $this->post('/teacher/activate/'.$second['token'], teacherActivationPayload($second['record']))
        ->assertRedirect('/teacher');
});

it('returns an activated teacher to the teacher portal through existing Fortify login', function () {
    ['token' => $token, 'record' => $record] = issueTeacherInvitation($this, teacherProvisioningUser());
    $this->post('/logout');
    $this->post('/teacher/activate/'.$token, teacherActivationPayload($record))->assertRedirect('/teacher');
    $this->post('/logout');

    $this->post('/login', [
        'email' => $record->email,
        'password' => 'ATeacherSafePassphrase2026!',
    ])->assertSessionHasNoErrors()->assertRedirect('/teacher');
    $this->assertAuthenticated();
});
