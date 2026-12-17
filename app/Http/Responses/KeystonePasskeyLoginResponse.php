<?php

namespace App\Http\Responses;

use App\Models\AdmissionsApplicantProfile;
use App\Models\GuardianRecord;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse;

class KeystonePasskeyLoginResponse implements PasskeyLoginResponse
{
    public function toResponse($request)
    {
        if (config('release.public_only') && config('admissions.enabled')) {
            if (! $request->user()->can_manage_admission_enquiries) {
                auth()->guard()->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                abort(403);
            }

            return $request->wantsJson() ? response()->json(['redirect' => '/admin/admission-enquiries']) : redirect('/admin/admission-enquiries');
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
            default => config('passkeys.redirect', '/'),
        };

        if ($request->wantsJson()) {
            return response()->json([
                'redirect' => redirect()->intended($destination)->getTargetUrl(),
            ]);
        }

        return redirect()->intended($destination);
    }
}
