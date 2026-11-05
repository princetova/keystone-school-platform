<?php

namespace App\Policies;

use App\Models\StudentRecord;
use App\Models\User;

class StudentRecordPolicy
{
    public function create(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can_issue_student_activations;
    }

    public function view(User $user, StudentRecord $studentRecord): bool
    {
        return $studentRecord->user_id !== null && $studentRecord->user_id === $user->id;
    }

    public function viewAsGuardian(User $user, StudentRecord $studentRecord): bool
    {
        return $user->guardianRecord()
            ->whereNotNull('verified_at')
            ->whereHas('studentLinks', fn ($query) => $query
                ->where('student_record_id', $studentRecord->id)
                ->whereNull('revoked_at'))
            ->exists();
    }
}
