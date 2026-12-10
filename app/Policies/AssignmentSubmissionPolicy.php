<?php

namespace App\Policies;

use App\Models\AssignmentSubmission;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AssignmentSubmissionPolicy
{
    public function view(User $user, AssignmentSubmission $submission): bool
    {
        $studentId = StudentRecord::query()->where('user_id', $user->id)->value('id');

        return ($studentId !== null && $submission->student_record_id === $studentId)
            || Gate::forUser($user)->allows('manage', $submission->assignment);
    }

    public function review(User $user, AssignmentSubmission $submission): bool
    {
        return Gate::forUser($user)->allows('manage', $submission->assignment);
    }
}
