<?php

use App\Actions\Fortify\CreateNewUser;
use App\Models\AttendanceChallenge;
use App\Models\AttendanceReportingPoint;
use App\Models\AttendanceVerifier;
use App\Models\AttendanceWorkday;
use App\Models\StaffAttendanceCorrection;
use App\Models\StaffAttendanceEvent;
use App\Models\StaffAttendanceException;
use App\Models\StaffAttendanceRecord;
use App\Models\TeacherRecord;
use App\Models\User;
use App\Services\StaffAttendanceService;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Testing\TestResponse;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array{manager: User, user: User, teacher: TeacherRecord, point: AttendanceReportingPoint, verifier: AttendanceVerifier, workday: AttendanceWorkday, secret_key: string} */
function attendanceFixture(string $localNow = '2026-11-06 07:15:00', bool $enforcement = true): array
{
    CarbonImmutable::setTestNow(CarbonImmutable::parse($localNow, 'Africa/Lagos'));
    config(['keystone.attendance.enforcement_approved' => $enforcement]);
    $manager = User::factory()->create(['email_verified_at' => now(), 'can_manage_staff_attendance' => true]);
    $user = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $user->id, 'first_name' => 'Ada', 'last_name' => 'Okafor', 'email' => $user->email, 'verified_by_user_id' => $manager->id, 'verified_at' => now(), 'activated_at' => now()]);
    $point = AttendanceReportingPoint::query()->create(['name' => 'Main Office Attendance Point', 'instructions' => 'Report beside the main office.', 'timezone' => 'Africa/Lagos', 'status' => 'active', 'verification_method' => 'signed_network', 'verifier_url' => 'https://attendance.keystone.test/attest', 'coverage_tested_at' => now(), 'coverage_notes' => 'Coverage confirmed at the reporting point and unavailable at the teachers lodge.', 'approved_at' => now(), 'created_by_user_id' => $manager->id]);
    $keypair = sodium_crypto_sign_keypair();
    $public = sodium_crypto_sign_publickey($keypair);
    $verifier = AttendanceVerifier::query()->create(['attendance_reporting_point_id' => $point->id, 'name' => 'Office network verifier', 'method' => 'signed_network', 'public_key' => base64_encode($public), 'fingerprint' => hash('sha256', $public), 'status' => 'active', 'last_rotated_at' => now(), 'created_by_user_id' => $manager->id]);
    $workday = AttendanceWorkday::query()->create(['attendance_reporting_point_id' => $point->id, 'work_date' => CarbonImmutable::now('Africa/Lagos')->toDateString(), 'opens_at' => '06:00', 'late_after' => '07:30', 'attendance_cutoff' => '08:00', 'closes_at' => '09:00', 'status' => 'scheduled', 'created_by_user_id' => $manager->id]);
    $workday->teachers()->attach($teacher->id);

    return compact('manager', 'user', 'teacher', 'point', 'verifier', 'workday') + ['secret_key' => sodium_crypto_sign_secretkey($keypair)];
}

/** @param array{user: User, teacher: TeacherRecord, verifier: AttendanceVerifier, workday: AttendanceWorkday, secret_key: string} $fixture */
function signedAttendance(array $fixture, $test): TestResponse
{
    $challengeResponse = $test->actingAs($fixture['user'])->postJson('/teacher/attendance/challenge')->assertOk();
    $challenge = $challengeResponse->json();
    $signedAt = now()->timestamp;
    $payload = app(StaffAttendanceService::class)->canonicalPayload($challenge['challenge_id'], $challenge['nonce'], $fixture['teacher']->id, $fixture['workday']->id, $fixture['verifier']->id, $signedAt);

    return $test->actingAs($fixture['user'])->postJson('/teacher/attendance/check-in', ['challenge_id' => $challenge['challenge_id'], 'nonce' => $challenge['nonce'], 'verifier_id' => $fixture['verifier']->id, 'signed_at' => $signedAt, 'signature' => base64_encode(sodium_crypto_sign_detached($payload, $fixture['secret_key']))]);
}

afterEach(function () {
    CarbonImmutable::setTestNow();
});

it('defaults attendance administration to deny and keeps public registration unprivileged', function () {
    $ordinary = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($ordinary)->get('/staff/attendance')->assertForbidden();
    $registered = app(CreateNewUser::class)->create(['name' => 'Public Applicant', 'email' => 'public.attendance@example.test', 'password' => 'Password123!', 'password_confirmation' => 'Password123!', 'registration_intent' => 'admissions', 'applicant_account_acknowledged' => true, 'can_manage_staff_attendance' => true]);
    expect($registered->fresh()->can_manage_staff_attendance)->toBeFalse();
});

it('keeps strict enforcement inactive until the physical pilot is approved', function () {
    $fixture = attendanceFixture(enforcement: false);
    $this->actingAs($fixture['user'])->get('/teacher/attendance')->assertOk()->assertInertia(fn (Assert $page) => $page->component('teacher/Attendance')->where('workday.enforcement_ready', false));
    $this->actingAs($fixture['user'])->postJson('/teacher/attendance/challenge')->assertUnprocessable()->assertJsonValidationErrors('attendance');
    expect(StaffAttendanceRecord::query()->count())->toBe(0);
});

it('registers a signed onsite check-in once using the server timestamp and Lagos date', function () {
    $fixture = attendanceFixture();
    signedAttendance($fixture, $this)->assertCreated()->assertJsonPath('record.late_status', 'on_time');
    $record = StaffAttendanceRecord::query()->sole();
    expect($record->attendance_date->toDateString())->toBe('2026-11-06')->and($record->checked_in_at->equalTo(now()))->toBeTrue()->and($record->verification_method)->toBe('signed_network');
    $this->actingAs($fixture['user'])->postJson('/teacher/attendance/challenge')->assertUnprocessable()->assertJsonValidationErrors('attendance');
    expect(fn () => StaffAttendanceRecord::query()->create($record->only(['attendance_workday_id', 'teacher_record_id', 'attendance_reporting_point_id', 'attendance_verifier_id', 'attendance_date', 'checked_in_at', 'status', 'late_status', 'verification_method', 'evidence_hash'])))->toThrow(QueryException::class);
});

it('rejects invalid, outside-point, expired, reused and unscheduled check-ins', function () {
    $fixture = attendanceFixture();
    $challenge = $this->actingAs($fixture['user'])->postJson('/teacher/attendance/challenge')->json();
    $this->actingAs($fixture['user'])->postJson('/teacher/attendance/check-in', ['challenge_id' => $challenge['challenge_id'], 'nonce' => $challenge['nonce'], 'verifier_id' => 999999, 'signed_at' => now()->timestamp, 'signature' => base64_encode(str_repeat('x', 64))])->assertUnprocessable()->assertJsonValidationErrors('attendance');
    $this->actingAs($fixture['user'])->postJson('/teacher/attendance/check-in', ['challenge_id' => $challenge['challenge_id'], 'nonce' => $challenge['nonce'], 'verifier_id' => $fixture['verifier']->id, 'signed_at' => now()->timestamp, 'signature' => base64_encode(str_repeat('x', 64))])->assertUnprocessable()->assertJsonValidationErrors('attendance');
    $this->actingAs($fixture['user'])->postJson('/teacher/attendance/check-in', ['challenge_id' => $challenge['challenge_id'], 'nonce' => $challenge['nonce']])->assertUnprocessable();
    expect(StaffAttendanceRecord::query()->count())->toBe(0);
    $fixture['workday']->teachers()->detach($fixture['teacher']->id);
    $this->actingAs($fixture['user'])->postJson('/teacher/attendance/challenge')->assertUnprocessable();
});

it('expires one-time challenges and rejects replay after a successful check-in', function () {
    $fixture = attendanceFixture();
    $challenge = $this->actingAs($fixture['user'])->postJson('/teacher/attendance/challenge')->assertOk()->json();
    AttendanceChallenge::query()->findOrFail($challenge['challenge_id'])->update(['expires_at' => now()->subSecond()]);
    $signedAt = now()->timestamp;
    $payload = app(StaffAttendanceService::class)->canonicalPayload($challenge['challenge_id'], $challenge['nonce'], $fixture['teacher']->id, $fixture['workday']->id, $fixture['verifier']->id, $signedAt);
    $attestation = ['challenge_id' => $challenge['challenge_id'], 'nonce' => $challenge['nonce'], 'verifier_id' => $fixture['verifier']->id, 'signed_at' => $signedAt, 'signature' => base64_encode(sodium_crypto_sign_detached($payload, $fixture['secret_key']))];
    $this->actingAs($fixture['user'])->postJson('/teacher/attendance/check-in', $attestation)->assertUnprocessable()->assertJsonValidationErrors('attendance');
    AttendanceChallenge::query()->findOrFail($challenge['challenge_id'])->update(['expires_at' => now()->addMinute()]);
    $this->actingAs($fixture['user'])->postJson('/teacher/attendance/check-in', $attestation)->assertCreated();
    $this->actingAs($fixture['user'])->postJson('/teacher/attendance/check-in', $attestation)->assertUnprocessable()->assertJsonValidationErrors('attendance');
});

it('uses Africa Lagos at the UTC date boundary and computes late arrival', function () {
    $fixture = attendanceFixture('2026-11-06 00:30:00');
    $fixture['workday']->update(['opens_at' => '00:00', 'late_after' => '00:15', 'attendance_cutoff' => '01:00', 'closes_at' => '02:00']);
    signedAttendance($fixture, $this)->assertCreated()->assertJsonPath('record.late_status', 'late');
    expect(StaffAttendanceRecord::query()->sole()->attendance_date->toDateString())->toBe('2026-11-06');
});

it('does not classify missing check-ins as absent before cutoff and honors exceptions', function () {
    $fixture = attendanceFixture('2026-11-06 07:15:00');
    StaffAttendanceException::query()->create(['teacher_record_id' => $fixture['teacher']->id, 'date_from' => '2026-11-06', 'date_to' => '2026-11-06', 'type' => 'off_campus_duty', 'reason' => 'Approved inter-school duty.', 'approved_by_user_id' => $fixture['manager']->id]);
    $this->actingAs($fixture['manager'])->get('/staff/attendance?date=2026-11-06')->assertOk()->assertInertia(fn (Assert $page) => $page->where('overview.absent', 0)->where('overview.pending', 0)->where('overview.authorized_exception', 1));
    StaffAttendanceException::query()->delete();
    $this->actingAs($fixture['manager'])->get('/staff/attendance?date=2026-11-06')->assertInertia(fn (Assert $page) => $page->where('overview.absent', 0)->where('overview.pending', 1));
    CarbonImmutable::setTestNow(CarbonImmutable::parse('2026-11-06 08:15:00', 'Africa/Lagos'));
    $this->actingAs($fixture['manager'])->get('/staff/attendance?date=2026-11-06')->assertInertia(fn (Assert $page) => $page->where('overview.absent', 1)->where('overview.pending', 0));
});

it('audits administrative corrections without changing the captured timestamp', function () {
    $fixture = attendanceFixture();
    signedAttendance($fixture, $this)->assertCreated();
    $record = StaffAttendanceRecord::query()->sole();
    $captured = $record->checked_in_at;
    $this->actingAs($fixture['user'])->put('/staff/attendance/records/'.$record->id.'/corrections', [])->assertForbidden();
    $this->actingAs($fixture['manager'])->put('/staff/attendance/records/'.$record->id.'/corrections', ['effective_check_in_at' => '2026-11-06T06:55:00+01:00', 'effective_late_status' => 'on_time', 'reason' => 'Approved correction from the network outage log.'])->assertSessionHasNoErrors();
    expect($record->fresh()->checked_in_at->equalTo($captured))->toBeTrue()->and(StaffAttendanceCorrection::query()->count())->toBe(1)->and(StaffAttendanceEvent::query()->where('event_type', 'manual_correction')->count())->toBe(1);
    $correction = StaffAttendanceCorrection::query()->sole();
    expect(fn () => $correction->update(['reason' => 'Changed']))->toThrow(LogicException::class);
});

it('rejects check-in for unauthenticated and unauthorized accounts', function () {
    $this->postJson('/teacher/attendance/challenge')->assertUnauthorized();
    $ordinary = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($ordinary)->get('/teacher/attendance')->assertForbidden();
});
