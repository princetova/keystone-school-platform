<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse;

class AdmissionsApplicantRegisterResponse implements RegisterResponse
{
    public function toResponse($request)
    {
        if ($request->wantsJson()) {
            return response()->json([
                'status' => 'account_created',
                'message' => 'A limited admissions applicant account has been created.',
            ], 201);
        }

        // The /admissions/account route is behind auth + verified.
        // A new applicant without verified email is routed to verification.
        return redirect()->route('admissions.account');
    }
}
