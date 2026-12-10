<?php

namespace App\Policies;

use App\Models\Assignment;
use App\Models\AssignmentEligibility;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;

class AssignmentPolicy
{
    public function manage(User $user, Assignment $assignment): bool
    {
        if (! $user->hasVerifiedEmail()) {
            return false;
        }

        $teacher = TeacherRecord::query()
            ->where('user_id', $user->id)
            ->whereNotNull('activated_at')
            ->whereNull('deactivated_at')
            ->first();

        return $teacher !== null
            && $assignment->teacher_record_id === $teacher->id
            && TeachingAssignment::query()
                ->whereKey($assignment->teaching_assignment_id)
                ->where('teacher_record_id', $teacher->id)
                ->where('academic_offering_id', $assignment->academic_offering_id)
                ->where('status', TeachingAssignment::STATUS_ASSIGNED)
                ->where('current_marker', 1)
                ->exists();
    }

    public function viewAsStudent(User $user, Assignment $assignment): bool
    {
        if (! $user->hasVerifiedEmail() || $assignment->state !== Assignment::STATE_PUBLISHED) {
            return false;
        }

        $studentId = StudentRecord::query()->where('user_id', $user->id)->value('id');

        return $studentId !== null && AssignmentEligibility::query()
            ->where('assignment_id', $assignment->id)
            ->where('student_record_id', $studentId)
            ->exists();
    }
}
