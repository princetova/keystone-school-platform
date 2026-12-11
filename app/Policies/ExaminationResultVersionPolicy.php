<?php

namespace App\Policies;

use App\Models\ExaminationResultVersion;
use App\Models\GuardianRecord;
use App\Models\User;

final class ExaminationResultVersionPolicy
{
    public function viewAdmin(User $user, ExaminationResultVersion $result): bool
    {
        return $user->hasVerifiedEmail()
            && $user->can_access_administrative_portal
            && $user->can_review_examination_results;
    }

    public function approve(User $user, ExaminationResultVersion $result): bool
    {
        return $user->hasVerifiedEmail()
            && $user->can_access_administrative_portal
            && $user->can_approve_examination_results;
    }

    public function publish(User $user, ExaminationResultVersion $result): bool
    {
        return $user->hasVerifiedEmail()
            && $user->can_access_administrative_portal
            && $user->can_publish_examination_results;
    }

    public function viewStudent(User $user, ExaminationResultVersion $result): bool
    {
        return $result->status === ExaminationResultVersion::STATUS_PUBLISHED
            && $result->studentRecord()->where('user_id', $user->id)->exists();
    }

    public function viewGuardian(User $user, ExaminationResultVersion $result): bool
    {
        if ($result->status !== ExaminationResultVersion::STATUS_PUBLISHED) {
            return false;
        }

        return GuardianRecord::query()
            ->where('user_id', $user->id)
            ->whereNotNull('verified_at')
            ->whereNotNull('activated_at')
            ->whereHas('studentLinks', fn ($query) => $query
                ->where('student_record_id', $result->student_record_id)
                ->whereNull('revoked_at'))
            ->exists();
    }
}
