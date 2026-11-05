<?php

namespace App\Services;

use App\Models\AcademicEnrollmentEvent;
use App\Models\AcademicSession;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class AcademicEnrollmentService
{
    public function enroll(
        StudentRecord $student,
        AcademicSession $session,
        SchoolGrade $grade,
        User $actor,
        ?string $effectiveOn,
        ?string $reason,
    ): StudentEnrollment {
        return DB::transaction(function () use ($student, $session, $grade, $actor, $effectiveOn, $reason): StudentEnrollment {
            $lockedStudent = StudentRecord::query()->lockForUpdate()->findOrFail($student->id);

            if ($lockedStudent->registration_number === null) {
                throw ValidationException::withMessages([
                    'student_record_id' => 'Only a student with a permanent school registration number can be enrolled.',
                ]);
            }

            $existing = StudentEnrollment::query()
                ->where('student_record_id', $student->id)
                ->where('academic_session_id', $session->id)
                ->where('current_marker', 1)
                ->lockForUpdate()
                ->first();

            if ($existing !== null) {
                throw ValidationException::withMessages([
                    'student_record_id' => 'This student already has a verified enrollment for the selected academic session.',
                ]);
            }

            $enrollment = StudentEnrollment::query()->create([
                'student_record_id' => $student->id,
                'academic_session_id' => $session->id,
                'school_grade_id' => $grade->id,
                'status' => StudentEnrollment::STATUS_ENROLLED,
                'current_marker' => 1,
                'effective_on' => $effectiveOn,
                'reason' => $reason,
                'created_by_user_id' => $actor->id,
            ]);

            AcademicEnrollmentEvent::query()->create([
                'student_record_id' => $student->id,
                'academic_session_id' => $session->id,
                'student_enrollment_id' => $enrollment->id,
                'to_school_grade_id' => $grade->id,
                'event_type' => 'enrolled',
                'reason' => $reason,
                'performed_by_user_id' => $actor->id,
                'context' => ['effective_on' => $effectiveOn],
                'created_at' => now(),
            ]);

            return $enrollment;
        }, attempts: 5);
    }

    public function correct(
        StudentEnrollment $enrollment,
        SchoolGrade $grade,
        User $actor,
        string $reason,
    ): StudentEnrollment {
        return DB::transaction(function () use ($enrollment, $grade, $actor, $reason): StudentEnrollment {
            $current = StudentEnrollment::query()->lockForUpdate()->findOrFail($enrollment->id);

            if ($current->current_marker !== 1 || $current->status !== StudentEnrollment::STATUS_ENROLLED) {
                throw ValidationException::withMessages([
                    'school_grade_id' => 'Only the current verified enrollment can be corrected.',
                ]);
            }

            if ($current->school_grade_id === $grade->id) {
                throw ValidationException::withMessages([
                    'school_grade_id' => 'Select a different grade before recording a correction.',
                ]);
            }

            $current->forceFill([
                'status' => StudentEnrollment::STATUS_SUPERSEDED,
                'current_marker' => null,
                'ended_at' => now(),
            ])->save();

            $replacement = StudentEnrollment::query()->create([
                'student_record_id' => $current->student_record_id,
                'academic_session_id' => $current->academic_session_id,
                'school_grade_id' => $grade->id,
                'status' => StudentEnrollment::STATUS_ENROLLED,
                'current_marker' => 1,
                'effective_on' => $current->effective_on,
                'reason' => $reason,
                'created_by_user_id' => $actor->id,
            ]);

            $current->forceFill(['superseded_by_enrollment_id' => $replacement->id])->save();

            AcademicEnrollmentEvent::query()->create([
                'student_record_id' => $current->student_record_id,
                'academic_session_id' => $current->academic_session_id,
                'student_enrollment_id' => $replacement->id,
                'from_school_grade_id' => $current->school_grade_id,
                'to_school_grade_id' => $grade->id,
                'event_type' => 'grade_corrected',
                'reason' => $reason,
                'performed_by_user_id' => $actor->id,
                'context' => ['superseded_enrollment_id' => $current->id],
                'created_at' => now(),
            ]);

            return $replacement;
        }, attempts: 5);
    }
}
