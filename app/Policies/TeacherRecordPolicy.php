<?php

namespace App\Policies;

use App\Models\TeacherRecord;
use App\Models\User;

class TeacherRecordPolicy
{
    public function create(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can_provision_teacher_accounts;
    }

    public function view(User $user, TeacherRecord $teacherRecord): bool
    {
        return $user->hasVerifiedEmail()
            && $teacherRecord->user_id === $user->id
            && $teacherRecord->activated_at !== null
            && $teacherRecord->deactivated_at === null;
    }
}
