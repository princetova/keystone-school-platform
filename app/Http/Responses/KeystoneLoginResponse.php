<?php

namespace App\Http\Responses;

use App\Models\AdmissionsApplicantProfile;
use App\Models\GuardianRecord;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Fortify;

class KeystoneLoginResponse implements LoginResponse
{
    public function toResponse($request)
    {
        if (config('release.public_only') && config('admissions.enabled')) {
            abort_unless($request->user()->can_manage_admission_enquiries, 403);

            return $request->wantsJson()
                ? response()->json(['two_factor' => false, 'redirect' => '/admin/admission-enquiries'])
                : redirect('/admin/admission-enquiries');
        }
        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        }

        $userId = $request->user()->getAuthIdentifier();
        $destination = match (true) {
            TeacherRecord::query()
                ->where('user_id', $userId)
                ->whereNotNull('activated_at')
                ->whereNull('deactivated_at')
                ->exists() => route('teacher.portal', absolute: false),
            GuardianRecord::query()
                ->where('user_id', $userId)
                ->whereNotNull('activated_at')
                ->exists() => route('parent.portal', absolute: false),
            StudentRecord::query()->where('user_id', $userId)->exists() => route('student.portal', absolute: false),
            AdmissionsApplicantProfile::query()->where('user_id', $userId)->exists() => route('admissions.account', absolute: false),
            default => Fortify::redirects('login'),
        };

        return redirect()->intended($destination);
    }
}
