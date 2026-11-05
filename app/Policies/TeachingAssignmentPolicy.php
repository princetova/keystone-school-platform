<?php

namespace App\Policies;

use App\Models\TeachingAssignment;
use App\Models\User;

class TeachingAssignmentPolicy
{
    public function create(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can_manage_teaching_assignments;
    }

    public function update(User $user, TeachingAssignment $teachingAssignment): bool
    {
        return $this->create($user);
    }

    public function delete(User $user, TeachingAssignment $teachingAssignment): bool
    {
        return $this->create($user);
    }

    public function view(User $user, TeachingAssignment $teachingAssignment): bool
    {
        return $user->hasVerifiedEmail()
            && $teachingAssignment->current_marker === 1
            && $teachingAssignment->status === TeachingAssignment::STATUS_ASSIGNED
            && $teachingAssignment->teacherRecord->user_id === $user->id
            && $teachingAssignment->teacherRecord->deactivated_at === null;
    }
}
