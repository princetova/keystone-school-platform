<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\GuardianActivationCredential;
use App\Models\GuardianRecord;
use App\Models\GuardianStudentLink;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\User;
use App\Models\WebsiteContent;
use App\Notifications\GuardianActivationInvitation;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function (): void {
    Notification::fake();
});

function guardianProvisioningUser(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'email_verified_at' => now(),
        'can_provision_guardian_accounts' => true,
    ], $attributes));
}

function parentPortalStudent(string $number = 'KS/KJ/26/0001', string $email = 'linked.child@example.test', int $sequence = 1): StudentRecord
{
    return StudentRecord::query()->create([
        'student_reference' => $number,
        'first_name' => 'Amara',
        'last_name' => 'Okafor',
        'registration_number' => $number,
        'admission_section' => str_contains($number, '/KS/') ? 'senior' : 'junior',
        'admission_year' => 2026,
        'registration_sequence' => $sequence,
        'parent_registered_phone' => '08012345678',
        'name' => 'Amara Okafor',
        'email' => $email,
        'verified_at' => now(),
    ]);
}

/** @return array{token:string,record:GuardianRecord,student:StudentRecord} */
function issueGuardianInvitation($test, User $issuer, ?StudentRecord $student = null, string $email = 'parent@example.test'): array
{
    $student ??= parentPortalStudent();
    $test->actingAs($issuer)->post('/staff/guardians', [
        'first_name' => 'Chinwe',
        'last_name' => 'Okafor',
        'guardian_email' => $email,
        'registered_phone' => '08012345678',
        'student_registration_number' => $student->registration_number,
    ])->assertSessionHasNoErrors()->assertRedirect('/staff/guardians');

    $token = null;
    Notification::assertSentOnDemand(
        GuardianActivationInvitation::class,
        function (GuardianActivationInvitation $notification, array $channels, AnonymousNotifiable $notifiable) use (&$token, $email): bool {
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
        'record' => GuardianRecord::query()->where('email', $email)->firstOrFail(),
        'student' => $student,
    ];
}

/** @return array<string,string> */
function guardianActivationPayload(GuardianRecord $record, StudentRecord $student): array
{
    return [
        'first_name' => $record->first_name,
        'last_name' => $record->last_name,
        'email' => (string) $record->email,
        'registered_phone' => $record->registered_phone,
        'student_registration_number' => (string) $student->registration_number,
        'password' => 'AParentSafePassphrase2026!',
        'password_confirmation' => 'AParentSafePassphrase2026!',
    ];
}

it('protects guardian administration and public registration cannot claim guardian authority', function () {
    $this->get('/staff/guardians')->assertRedirect('/login');
    $unauthorized = User::factory()->create(['can_provision_guardian_accounts' => false]);
    $this->actingAs($unauthorized)->get('/staff/guardians')->assertForbidden();
    $this->actingAs($unauthorized)->post('/staff/guardians', [])->assertForbidden();
    $unverified = guardianProvisioningUser(['email_verified_at' => null]);
    $this->actingAs($unverified)->get('/staff/guardians')->assertRedirect(route('verification.notice'));

    $this->post('/logout');
    $this->post(route('register.store'), [
        'name' => 'Public Applicant',
        'email' => 'parent.claim@example.test',
        'password' => 'A-secure-applicant-password-2026!',
        'password_confirmation' => 'A-secure-applicant-password-2026!',
        'registration_intent' => 'admissions',
        'applicant_account_acknowledged' => true,
        'can_provision_guardian_accounts' => true,
    ])->assertRedirect(route('admissions.account'));

    $applicant = User::query()->where('email', 'parent.claim@example.test')->firstOrFail();
    expect($applicant->can_provision_guardian_accounts)->toBeFalse()
        ->and(GuardianRecord::query()->where('user_id', $applicant->id)->exists())->toBeFalse();
});

it('issues a hashed one-time invitation and activates the identity-matched parent account', function () {
    ['token' => $token, 'record' => $record, 'student' => $student] = issueGuardianInvitation($this, guardianProvisioningUser());
    $credential = GuardianActivationCredential::query()->where('guardian_record_id', $record->id)->firstOrFail();

    expect($credential->token_hash)->toBe(hash('sha256', $token))
        ->and($credential->token_hash)->not->toContain($token)
        ->and($credential->expires_at->isFuture())->toBeTrue();
    $this->assertDatabaseHas('guardian_student_links', [
        'guardian_record_id' => $record->id,
        'student_record_id' => $student->id,
        'revoked_at' => null,
    ]);
    $this->post('/logout');

    $this->get('/parent/activate/'.$token)->assertOk()->assertHeader('Cache-Control', 'no-store, private')
        ->assertInertia(fn (Assert $page) => $page->component('parent/Activation')->where('state', 'valid')->where('guardian.masked_email', 'p•••••@example.test'));
    $this->post('/parent/activate/'.$token, guardianActivationPayload($record, $student))
        ->assertSessionHasNoErrors()->assertRedirect('/parent');

    $parent = User::query()->where('email', 'parent@example.test')->firstOrFail();
    expect($record->fresh()->user_id)->toBe($parent->id)
        ->and($record->fresh()->activated_at)->not->toBeNull()
        ->and($parent->hasVerifiedEmail())->toBeTrue()
        ->and($parent->can_provision_guardian_accounts)->toBeFalse()
        ->and($parent->can_issue_student_activations)->toBeFalse()
        ->and(Hash::check('AParentSafePassphrase2026!', $parent->password))->toBeTrue();

    $this->get('/parent')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('parent/Dashboard')
        ->where('guardian.first_name', 'Chinwe')
        ->where('student.registration_number', 'KS/KJ/26/0001')
        ->where('attendance.status', 'not_available')
        ->where('results.status', 'not_available')
        ->missing('student.parent_registered_phone'));
});

it('rejects expired reused invalid and identity-mismatched activation attempts', function () {
    $payloadRecord = new GuardianRecord(['first_name' => 'Chinwe', 'last_name' => 'Okafor', 'email' => 'parent@example.test', 'registered_phone' => '08012345678']);
    $payloadStudent = new StudentRecord(['registration_number' => 'KS/KJ/26/0001']);
    $this->get('/parent/activate/not-a-real-token')->assertInertia(fn (Assert $page) => $page->where('state', 'invalid'));
    $this->post('/parent/activate/not-a-real-token', guardianActivationPayload($payloadRecord, $payloadStudent))->assertSessionHasErrors('credential');

    ['token' => $token, 'record' => $record, 'student' => $student] = issueGuardianInvitation($this, guardianProvisioningUser(), parentPortalStudent('KS/KJ/26/0002', 'expired.child@example.test', 2), 'expired.parent@example.test');
    $this->post('/logout');
    GuardianActivationCredential::query()->where('guardian_record_id', $record->id)->update(['expires_at' => now()->subMinute()]);
    $this->get('/parent/activate/'.$token)->assertInertia(fn (Assert $page) => $page->where('state', 'expired'));
    $this->post('/parent/activate/'.$token, guardianActivationPayload($record, $student))->assertSessionHasErrors('credential');

    ['token' => $validToken, 'record' => $validRecord, 'student' => $validStudent] = issueGuardianInvitation($this, guardianProvisioningUser(), parentPortalStudent('KS/KJ/26/0003', 'valid.child@example.test', 3), 'valid.parent@example.test');
    $this->post('/logout');
    $wrong = guardianActivationPayload($validRecord, $validStudent);
    $wrong['registered_phone'] = '08099999999';
    $this->post('/parent/activate/'.$validToken, $wrong)->assertSessionHasErrors('registered_phone');
    $this->post('/parent/activate/'.$validToken, guardianActivationPayload($validRecord, $validStudent))->assertRedirect('/parent');
    $this->post('/logout');
    $this->get('/parent/activate/'.$validToken)->assertInertia(fn (Assert $page) => $page->where('state', 'used'));
    $this->post('/parent/activate/'.$validToken, guardianActivationPayload($validRecord, $validStudent))->assertSessionHasErrors('credential');
    expect(User::query()->where('email', 'valid.parent@example.test')->count())->toBe(1);
});

it('supports multiple authorized children while preventing cross-family access', function () {
    $issuer = guardianProvisioningUser();
    ['token' => $token, 'record' => $record, 'student' => $first] = issueGuardianInvitation($this, $issuer);
    $this->post('/logout');
    $this->post('/parent/activate/'.$token, guardianActivationPayload($record, $first))->assertRedirect('/parent');
    $parent = User::query()->where('email', 'parent@example.test')->firstOrFail();

    $second = parentPortalStudent('KS/KS/26/0002', 'second.child@example.test', 2);
    $this->actingAs($issuer)->post('/staff/guardians', [
        'first_name' => 'Chinwe', 'last_name' => 'Okafor', 'guardian_email' => 'parent@example.test',
        'registered_phone' => '08012345678', 'student_registration_number' => $second->registration_number,
    ])->assertSessionHasNoErrors()->assertRedirect('/staff/guardians');

    $this->actingAs($parent)->get('/parent?child='.$second->id)->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('student.id', $second->id)->has('children', 2));
    $unrelated = parentPortalStudent('KS/KJ/26/0099', 'unrelated@example.test', 99);
    $this->actingAs($parent)->get('/parent?child='.$unrelated->id)->assertForbidden();
});

it('ends parent access immediately when the final student relationship is revoked', function () {
    $issuer = guardianProvisioningUser();
    ['token' => $token, 'record' => $record, 'student' => $student] = issueGuardianInvitation($this, $issuer);
    $this->post('/logout');
    $this->post('/parent/activate/'.$token, guardianActivationPayload($record, $student))->assertRedirect('/parent');
    $parent = User::query()->where('email', 'parent@example.test')->firstOrFail();
    $link = GuardianStudentLink::query()->where('guardian_record_id', $record->id)->firstOrFail();

    $this->actingAs($issuer)->delete('/staff/guardians/links/'.$link->id, ['reason' => 'Relationship authorization withdrawn by the school.'])
        ->assertSessionHasNoErrors()->assertRedirect('/staff/guardians');
    $this->actingAs($parent)->get('/parent')->assertForbidden();
    expect($parent->can('viewAsGuardian', $student))->toBeFalse();
    $this->assertDatabaseHas('guardian_security_events', ['event_type' => 'student_link_revoked']);
});

it('shows only verified enrollment subjects and published school communications', function () {
    $issuer = guardianProvisioningUser();
    ['token' => $token, 'record' => $record, 'student' => $student] = issueGuardianInvitation($this, $issuer);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $issuer->id, 'updated_by_user_id' => $issuer->id]);
    $grade = SchoolGrade::query()->create(['name' => 'JSS 1', 'code' => 'JSS1', 'is_active' => true, 'created_by_user_id' => $issuer->id]);
    $subject = Subject::query()->create(['name' => 'Mathematics', 'code' => 'MTH', 'is_active' => true, 'created_by_user_id' => $issuer->id]);
    AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $issuer->id]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => 'enrolled', 'current_marker' => 1, 'created_by_user_id' => $issuer->id]);
    WebsiteContent::query()->create(['content_type' => WebsiteContent::TYPE_NEWS, 'title' => 'Verified school notice', 'slug' => 'verified-school-notice', 'body' => 'Notice body', 'status' => WebsiteContent::STATUS_PUBLISHED, 'published_at' => now(), 'created_by' => $issuer->id]);
    WebsiteContent::query()->create(['content_type' => WebsiteContent::TYPE_NEWS, 'title' => 'Draft notice', 'slug' => 'draft-notice', 'body' => 'Draft', 'status' => WebsiteContent::STATUS_DRAFT, 'created_by' => $issuer->id]);
    WebsiteContent::query()->create(['content_type' => WebsiteContent::TYPE_EVENT, 'title' => 'Open Day', 'slug' => 'open-day-parent', 'body' => 'Event', 'status' => WebsiteContent::STATUS_PUBLISHED, 'published_at' => now(), 'event_starts_at' => now()->addWeek(), 'created_by' => $issuer->id]);
    $this->post('/logout');
    $this->post('/parent/activate/'.$token, guardianActivationPayload($record, $student))->assertRedirect('/parent');

    $this->get('/parent')->assertInertia(fn (Assert $page) => $page
        ->where('academic_context.grade', 'JSS 1')->where('academic_context.session', '2026/2027')
        ->has('subjects', 1)->where('subjects.0.name', 'Mathematics')
        ->has('announcements', 1)->where('announcements.0.title', 'Verified school notice')
        ->has('calendar', 1)->where('calendar.0.title', 'Open Day'));
});

it('returns an activated parent to the parent portal through existing Fortify login', function () {
    ['token' => $token, 'record' => $record, 'student' => $student] = issueGuardianInvitation($this, guardianProvisioningUser());
    $this->post('/logout');
    $this->post('/parent/activate/'.$token, guardianActivationPayload($record, $student))->assertRedirect('/parent');
    $this->post('/logout');
    $this->post('/login', ['email' => 'parent@example.test', 'password' => 'AParentSafePassphrase2026!'])
        ->assertSessionHasNoErrors()->assertRedirect('/parent');
    $this->assertAuthenticated();
});
