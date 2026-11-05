<?php

namespace App\Http\Responses;

use App\Models\AdmissionsApplicantProfile;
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

        $destination = AdmissionsApplicantProfile::query()
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->exists()
                ? route('admissions.account', absolute: false)
                : Fortify::redirects('email-verification');

        return redirect()->intended($destination.'?verified=1');
    }
}
