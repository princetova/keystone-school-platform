<?php

namespace App\Services;

use App\Models\AcademicOffering;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\TeachingAssignmentEvent;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class TeachingAssignmentService
{
    public function assign(
        TeacherRecord $teacher,
        AcademicOffering $offering,
        User $actor,
        ?string $reason,
    ): TeachingAssignment {
        return DB::transaction(function () use ($teacher, $offering, $actor, $reason): TeachingAssignment {
            $lockedTeacher = TeacherRecord::query()->whereKey($teacher->id)->lockForUpdate()->firstOrFail();

            if ($lockedTeacher->deactivated_at !== null) {
                throw ValidationException::withMessages([
                    'teacher_record_id' => 'A deactivated teacher record cannot receive an assignment.',
                ]);
            }

            $duplicate = TeachingAssignment::query()
                ->where('teacher_record_id', $teacher->id)
                ->where('academic_offering_id', $offering->id)
                ->where('current_marker', 1)
                ->lockForUpdate()
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'academic_offering_id' => 'This teacher already has an active assignment for the selected offering.',
                ]);
            }

            $assignment = TeachingAssignment::query()->create([
                'teacher_record_id' => $teacher->id,
                'academic_offering_id' => $offering->id,
                'status' => TeachingAssignment::STATUS_ASSIGNED,
                'current_marker' => 1,
                'assigned_at' => now(),
                'reason' => $reason,
                'created_by_user_id' => $actor->id,
            ]);

            $this->recordEvent($assignment, 'assigned', $actor, null, $offering->id, $reason);

            return $assignment;
        }, attempts: 5);
    }

    public function correct(
        TeachingAssignment $assignment,
        AcademicOffering $offering,
        User $actor,
        string $reason,
    ): TeachingAssignment {
        return DB::transaction(function () use ($assignment, $offering, $actor, $reason): TeachingAssignment {
            $current = TeachingAssignment::query()->whereKey($assignment->id)->lockForUpdate()->firstOrFail();

            if ($current->current_marker !== 1 || $current->status !== TeachingAssignment::STATUS_ASSIGNED) {
                throw ValidationException::withMessages([
                    'academic_offering_id' => 'Only an active teaching assignment can be corrected.',
                ]);
            }

            if ($current->academic_offering_id === $offering->id) {
                throw ValidationException::withMessages([
                    'academic_offering_id' => 'Select a different offering before recording a correction.',
                ]);
            }

            $duplicate = TeachingAssignment::query()
                ->where('teacher_record_id', $current->teacher_record_id)
                ->where('academic_offering_id', $offering->id)
                ->where('current_marker', 1)
                ->lockForUpdate()
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'academic_offering_id' => 'This teacher already has an active assignment for the corrected offering.',
                ]);
            }

            $current->forceFill([
                'status' => TeachingAssignment::STATUS_CORRECTED,
                'current_marker' => null,
                'revoked_at' => now(),
            ])->save();

            $replacement = TeachingAssignment::query()->create([
                'teacher_record_id' => $current->teacher_record_id,
                'academic_offering_id' => $offering->id,
                'status' => TeachingAssignment::STATUS_ASSIGNED,
                'current_marker' => 1,
                'assigned_at' => now(),
                'reason' => $reason,
                'created_by_user_id' => $actor->id,
            ]);

            $current->forceFill(['superseded_by_assignment_id' => $replacement->id])->save();
            $this->recordEvent(
                $replacement,
                'corrected',
                $actor,
                $current->academic_offering_id,
                $offering->id,
                $reason,
                ['superseded_assignment_id' => $current->id],
            );

            return $replacement;
        }, attempts: 5);
    }

    public function revoke(TeachingAssignment $assignment, User $actor, string $reason): void
    {
        DB::transaction(function () use ($assignment, $actor, $reason): void {
            $current = TeachingAssignment::query()->whereKey($assignment->id)->lockForUpdate()->firstOrFail();

            if ($current->current_marker !== 1 || $current->status !== TeachingAssignment::STATUS_ASSIGNED) {
                throw ValidationException::withMessages([
                    'reason' => 'Only an active teaching assignment can be revoked.',
                ]);
            }

            $current->forceFill([
                'status' => TeachingAssignment::STATUS_REVOKED,
                'current_marker' => null,
                'revoked_at' => now(),
                'reason' => $reason,
            ])->save();

            $this->recordEvent(
                $current,
                'revoked',
                $actor,
                $current->academic_offering_id,
                null,
                $reason,
            );
        }, attempts: 5);
    }

    /** @param array<string, int|string> $context */
    private function recordEvent(
        TeachingAssignment $assignment,
        string $eventType,
        User $actor,
        ?int $fromOfferingId,
        ?int $toOfferingId,
        ?string $reason,
        array $context = [],
    ): void {
        TeachingAssignmentEvent::query()->create([
            'teacher_record_id' => $assignment->teacher_record_id,
            'teaching_assignment_id' => $assignment->id,
            'from_academic_offering_id' => $fromOfferingId,
            'to_academic_offering_id' => $toOfferingId,
            'event_type' => $eventType,
            'reason' => $reason,
            'performed_by_user_id' => $actor->id,
            'context' => $context,
            'created_at' => now(),
        ]);
    }
}
