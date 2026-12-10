<?php

namespace App\Policies;

use App\Models\PracticeQuestion;
use App\Models\User;

class PracticeQuestionPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can_manage_practice_questions;
    }

    public function publish(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can_publish_practice_questions;
    }

    public function viewStudent(User $user, PracticeQuestion $question): bool
    {
        return $user->hasVerifiedEmail() && $question->status === PracticeQuestion::STATUS_PUBLISHED;
    }
}
