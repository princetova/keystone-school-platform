<?php

namespace App\Policies;

use App\Models\GuardianRecord;
use App\Models\User;

class GuardianRecordPolicy
{
    public function view(User $user, GuardianRecord $guardianRecord): bool
    {
        return $guardianRecord->user_id !== null
            && $guardianRecord->user_id === $user->id;
    }
}
