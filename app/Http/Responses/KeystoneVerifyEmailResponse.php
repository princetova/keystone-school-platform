<?php

namespace App\Http\Responses;

use App\Models\AdmissionsApplicantProfile;
use App\Models\TeacherRecord;
use Illuminate\Http\JsonResponse;
use Laravel\Fortify\Contracts\VerifyEmailResponse;
use Laravel\Fortify\Fortify;

class KeystoneVerifyEmailResponse implements VerifyEmailResponse
{
    public function toResponse($request)
    {
        if ($request->wantsJson()) {
            return new JsonResponse('', 204);
        }

        $userId = $request->user()->getAuthIdentifier();
        $destination = match (true) {
            TeacherRecord::query()
                ->where('user_id', $userId)
                ->whereNotNull('activated_at')
                ->whereNull('deactivated_at')
                ->exists() => route('teacher.portal', absolute: false),
            AdmissionsApplicantProfile::query()->where('user_id', $userId)->exists() => route('admissions.account', absolute: false),
            default => Fortify::redirects('email-verification'),
        };

        return redirect()->intended($destination.'?verified=1');
    }
}
