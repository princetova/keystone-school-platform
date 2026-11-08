<?php

namespace App\Policies;

use App\Models\ExaminationAttempt;
use App\Models\StudentRecord;
use App\Models\User;

class ExaminationAttemptPolicy
{
    public function view(User $user, ExaminationAttempt $attempt): bool
    {
        return $user->hasVerifiedEmail() && StudentRecord::query()->whereKey($attempt->student_record_id)->where('user_id', $user->id)->whereNotNull('activated_at')->exists();
    }

    public function update(User $user, ExaminationAttempt $attempt): bool
    {
        return $attempt->status === ExaminationAttempt::STATUS_IN_PROGRESS && $this->view($user, $attempt);
    }
}
