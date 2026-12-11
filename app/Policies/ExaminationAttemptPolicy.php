<?php

namespace App\Policies;

use App\Models\ExaminationAttempt;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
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

    public function viewTeacherScript(User $user, ExaminationAttempt $attempt): bool
    {
        $teacher = TeacherRecord::query()
            ->where('user_id', $user->id)
            ->whereNotNull('activated_at')
            ->whereNull('deactivated_at')
            ->first();

        return $this->teacherCanAccess($user, $attempt, $teacher);
    }

    public function markTeacherScript(User $user, ExaminationAttempt $attempt): bool
    {
        $teacher = TeacherRecord::query()
            ->where('user_id', $user->id)
            ->whereNotNull('activated_at')
            ->whereNull('deactivated_at')
            ->first();

        return $this->teacherCanAccess($user, $attempt, $teacher);
    }

    private function teacherCanAccess(User $user, ExaminationAttempt $attempt, ?TeacherRecord $teacher): bool
    {
        return $user->hasVerifiedEmail()
            && $attempt->status === ExaminationAttempt::STATUS_SUBMITTED
            && $teacher !== null
            && TeachingAssignment::query()
                ->where('teacher_record_id', $teacher->id)
                ->where('academic_offering_id', $attempt->schedule()->value('academic_offering_id'))
                ->where('status', TeachingAssignment::STATUS_ASSIGNED)
                ->where('current_marker', 1)
                ->exists();
    }
}
