<?php

namespace App\Http\Responses;

use App\Models\AdmissionsApplicantProfile;
use App\Models\StudentRecord;
use Laravel\Passkeys\Contracts\PasskeyLoginResponse;

class KeystonePasskeyLoginResponse implements PasskeyLoginResponse
{
    public function toResponse($request)
    {
        $userId = $request->user()->getAuthIdentifier();
        $destination = match (true) {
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
