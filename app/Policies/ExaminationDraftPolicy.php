<?php

namespace App\Policies;

use App\Models\ExaminationDraft;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;

class ExaminationDraftPolicy
{
    public function view(User $user, ExaminationDraft $draft): bool
    {
        return $this->ownsActiveAssignment($user, $draft);
    }

    public function update(User $user, ExaminationDraft $draft): bool
    {
        return in_array($draft->state, [ExaminationDraft::STATE_DRAFT, ExaminationDraft::STATE_READY, ExaminationDraft::STATE_RETURNED], true)
            && $this->ownsActiveAssignment($user, $draft);
    }

    public function submit(User $user, ExaminationDraft $draft): bool
    {
        return $draft->state === ExaminationDraft::STATE_READY && $this->ownsActiveAssignment($user, $draft);
    }

    private function ownsActiveAssignment(User $user, ExaminationDraft $draft): bool
    {
        $teacher = TeacherRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->first();

        return $user->hasVerifiedEmail() && $teacher !== null && $draft->teacher_record_id === $teacher->id
            && TeachingAssignment::query()->where('teacher_record_id', $teacher->id)
                ->where('academic_offering_id', $draft->academic_offering_id)
                ->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1)->exists();
    }
}
