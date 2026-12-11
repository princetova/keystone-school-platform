<?php

namespace App\Policies;

use App\Models\Lesson;
use App\Models\TeacherRecord;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LessonPolicy
{
    use HandlesAuthorization;

    public function manage(User $user, Lesson $lesson): bool
    {
        $teacher = TeacherRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->first();

        return $user->hasVerifiedEmail() && $teacher !== null && $lesson->teacher_record_id === $teacher->id
            && $lesson->teachingAssignment()->where('teacher_record_id', $teacher->id)->where('status', 'assigned')->where('current_marker', 1)->exists();
    }

    public function review(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can_review_lessons;
    }

    public function publish(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can_publish_lessons;
    }
}
