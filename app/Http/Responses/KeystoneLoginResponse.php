<?php

namespace App\Http\Responses;

use App\Models\AdmissionsApplicantProfile;
use App\Models\StudentRecord;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Fortify;

class KeystoneLoginResponse implements LoginResponse
{
    public function toResponse($request)
    {
        if ($request->wantsJson()) {
            return response()->json(['two_factor' => false]);
        }

        $userId = $request->user()->getAuthIdentifier();
        $destination = match (true) {
            StudentRecord::query()->where('user_id', $userId)->exists() => route('student.portal', absolute: false),
            AdmissionsApplicantProfile::query()->where('user_id', $userId)->exists() => route('admissions.account', absolute: false),
            default => Fortify::redirects('login'),
        };

        return redirect()->intended($destination);
    }
}
