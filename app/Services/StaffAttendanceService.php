<?php

namespace App\Services;

use App\Models\AttendanceChallenge;
use App\Models\AttendanceVerifier;
use App\Models\AttendanceWorkday;
use App\Models\StaffAttendanceEvent;
use App\Models\StaffAttendanceRecord;
use App\Models\TeacherRecord;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class StaffAttendanceService
{
    /** @return array{challenge_id: string, nonce: string, expires_at: string, verifier_url: string, teacher_id: int, workday_id: int} */
    public function issueChallenge(User $user, ?string $ip): array
    {
        $teacher = $this->activeTeacher($user);
        $workday = $this->scheduledWorkday($teacher);
        $this->assertEnforcementReady($workday);
        $this->assertWindowOpen($workday);

        if (StaffAttendanceRecord::query()->where('attendance_workday_id', $workday->id)->where('teacher_record_id', $teacher->id)->exists()) {
            throw ValidationException::withMessages(['attendance' => 'Attendance has already been registered for this scheduled workday.']);
        }

        $nonce = Str::random(64);
        $challenge = AttendanceChallenge::query()->create([
            'teacher_record_id' => $teacher->id,
            'attendance_workday_id' => $workday->id,
            'nonce_hash' => hash('sha256', $nonce),
            'expires_at' => now()->addSeconds((int) config('keystone.attendance.challenge_ttl_seconds')),
            'request_ip' => $ip,
            'created_at' => now(),
        ]);

        StaffAttendanceEvent::query()->create([
            'teacher_record_id' => $teacher->id,
            'attendance_workday_id' => $workday->id,
            'actor_user_id' => $user->id,
            'event_type' => 'challenge_issued',
            'context' => ['challenge_id' => $challenge->id],
            'created_at' => now(),
        ]);

        return [
            'challenge_id' => $challenge->id,
            'nonce' => $nonce,
            'expires_at' => $challenge->expires_at->toIso8601String(),
            'verifier_url' => (string) $workday->reportingPoint->verifier_url,
            'teacher_id' => $teacher->id,
            'workday_id' => $workday->id,
        ];
    }

    /** @param array{challenge_id: string, nonce: string, verifier_id: int, signed_at: int, signature: string} $attestation */
    public function checkIn(User $user, array $attestation): StaffAttendanceRecord
    {
        $teacher = $this->activeTeacher($user);

        return DB::transaction(function () use ($user, $teacher, $attestation): StaffAttendanceRecord {
            $challenge = AttendanceChallenge::query()->lockForUpdate()->whereKey($attestation['challenge_id'])->first();
            if ($challenge === null || $challenge->teacher_record_id !== $teacher->id) {
                $this->reject('The onsite verification challenge is invalid.');
            }
            if ($challenge->used_at !== null || $challenge->expires_at->isPast()) {
                $this->reject('The onsite verification challenge has expired or was already used.');
            }
            if (! hash_equals($challenge->nonce_hash, hash('sha256', $attestation['nonce']))) {
                $this->reject('The onsite verification challenge does not match.');
            }

            $workday = AttendanceWorkday::query()->with('reportingPoint')->lockForUpdate()->findOrFail($challenge->attendance_workday_id);
            $this->assertEnforcementReady($workday);
            $this->assertWindowOpen($workday);
            if (! $workday->teachers()->whereKey($teacher->id)->exists()) {
                $this->reject('You are not scheduled for this attendance workday.');
            }

            $verifier = AttendanceVerifier::query()
                ->whereKey($attestation['verifier_id'])
                ->where('attendance_reporting_point_id', $workday->attendance_reporting_point_id)
                ->where('status', 'active')
                ->first();
            if ($verifier === null) {
                $this->reject('This verifier is not approved for the designated reporting point.');
            }

            $signedAt = CarbonImmutable::createFromTimestampUTC((int) $attestation['signed_at']);
            if (abs($signedAt->diffInSeconds(now(), false)) > (int) config('keystone.attendance.signed_timestamp_skew_seconds')) {
                $this->reject('The onsite verification response is outside the permitted time window.');
            }

            $publicKey = base64_decode($verifier->public_key, true);
            $signature = base64_decode($attestation['signature'], true);
            if ($publicKey === false || strlen($publicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES || $signature === false || strlen($signature) !== SODIUM_CRYPTO_SIGN_BYTES) {
                $this->reject('The onsite verification response is malformed.');
            }
            $payload = $this->canonicalPayload($challenge->id, $attestation['nonce'], $teacher->id, $workday->id, $verifier->id, (int) $attestation['signed_at']);
            if (! sodium_crypto_sign_verify_detached($signature, $payload, $publicKey)) {
                $this->reject('Physical presence at the designated attendance point could not be verified.');
            }

            $capturedAt = CarbonImmutable::now('UTC');
            $lateStatus = $this->lateStatus($workday, $capturedAt);
            try {
                $record = StaffAttendanceRecord::query()->create([
                    'attendance_workday_id' => $workday->id,
                    'teacher_record_id' => $teacher->id,
                    'attendance_reporting_point_id' => $workday->attendance_reporting_point_id,
                    'attendance_verifier_id' => $verifier->id,
                    'attendance_date' => $workday->work_date,
                    'checked_in_at' => $capturedAt,
                    'status' => 'present',
                    'late_status' => $lateStatus,
                    'verification_method' => $verifier->method,
                    'evidence_hash' => hash('sha256', $payload.'|'.$attestation['signature']),
                ]);
            } catch (QueryException) {
                throw ValidationException::withMessages(['attendance' => 'Attendance has already been registered for this scheduled workday.']);
            }

            $challenge->forceFill(['used_at' => $capturedAt])->save();
            StaffAttendanceEvent::query()->create([
                'staff_attendance_record_id' => $record->id,
                'teacher_record_id' => $teacher->id,
                'attendance_workday_id' => $workday->id,
                'actor_user_id' => $user->id,
                'event_type' => 'check_in_verified',
                'context' => ['verifier_id' => $verifier->id, 'late_status' => $lateStatus],
                'created_at' => $capturedAt,
            ]);

            return $record;
        }, attempts: 5);
    }

    public function canonicalPayload(string $challengeId, string $nonce, int $teacherId, int $workdayId, int $verifierId, int $signedAt): string
    {
        return implode("\n", ['keystone-attendance-v1', $challengeId, $nonce, $teacherId, $workdayId, $verifierId, $signedAt]);
    }

    public function activeTeacher(User $user): TeacherRecord
    {
        $teacher = TeacherRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->first();
        if ($teacher === null) {
            abort(403, 'Attendance registration requires an active school-authorized teacher account.');
        }

        return $teacher;
    }

    public function scheduledWorkday(TeacherRecord $teacher): AttendanceWorkday
    {
        $today = CarbonImmutable::now((string) config('keystone.attendance.timezone'))->toDateString();
        $workday = AttendanceWorkday::query()->with('reportingPoint')
            ->whereDate('work_date', $today)->where('status', 'scheduled')
            ->whereHas('teachers', fn ($query) => $query->whereKey($teacher->id))->first();
        if ($workday === null) {
            throw ValidationException::withMessages(['attendance' => 'No attendance workday is scheduled for you today.']);
        }

        return $workday;
    }

    private function assertEnforcementReady(AttendanceWorkday $workday): void
    {
        $point = $workday->reportingPoint;
        if (! config('keystone.attendance.enforcement_approved') || $point->status !== 'active' || $point->approved_at === null || $point->coverage_tested_at === null || blank($point->coverage_notes) || blank($point->verifier_url)) {
            throw ValidationException::withMessages(['attendance' => 'Attendance location enforcement is not yet approved for live use. Please follow the authorized exception process.']);
        }
    }

    private function assertWindowOpen(AttendanceWorkday $workday): void
    {
        $timezone = (string) config('keystone.attendance.timezone');
        $now = CarbonImmutable::now($timezone);
        $opens = CarbonImmutable::parse($workday->work_date->toDateString().' '.$workday->opens_at, $timezone);
        $closes = CarbonImmutable::parse($workday->work_date->toDateString().' '.$workday->closes_at, $timezone);
        if ($now->lt($opens) || $now->gt($closes)) {
            $this->reject('Attendance registration is outside today’s approved check-in window.');
        }
    }

    private function lateStatus(AttendanceWorkday $workday, CarbonImmutable $capturedAt): string
    {
        if ($workday->late_after === null) {
            return 'not_configured';
        }
        $timezone = (string) config('keystone.attendance.timezone');
        $lateAfter = CarbonImmutable::parse($workday->work_date->toDateString().' '.$workday->late_after, $timezone);

        return $capturedAt->setTimezone($timezone)->gt($lateAfter) ? 'late' : 'on_time';
    }

    private function reject(string $message): never
    {
        throw ValidationException::withMessages(['attendance' => $message]);
    }
}
