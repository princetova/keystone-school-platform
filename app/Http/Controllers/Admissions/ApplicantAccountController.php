<?php

namespace App\Http\Controllers\Admissions;

use App\Http\Controllers\Controller;
use App\Models\AdmissionsApplicantProfile;
use App\Models\AdmissionsInterest;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ApplicantAccountController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $user = $request->user();

        // Only the authenticated applicant's profile may be used. Never accept
        // an applicant or interest identifier from a URL, query or form field.
        $profile = AdmissionsApplicantProfile::query()
            ->where('user_id', $user->getAuthIdentifier())
            ->first();

        if ($profile === null) {
            abort(403, 'This workspace requires an admissions applicant account.');
        }

        $interest = AdmissionsInterest::query()
            ->where('admissions_applicant_profile_id', $profile->id)
            ->first(['id', 'status', 'programme_interest', 'updated_at', 'submitted_at']);

        return Inertia::render('admissions/ApplicantAccount', [
            'applicant' => [
                'name' => $user->name,
            ],
            // A preliminary enquiry, not a formal application or enrollment.
            'interestSummary' => $interest ? [
                'status' => $interest->status,
                'programme_interest' => $interest->programme_interest,
                'updated_at' => $interest->updated_at?->toIso8601String(),
                'submitted_at' => $interest->submitted_at?->toIso8601String(),
            ] : null,
            'formalApplicationsEnabled' => false,
        ]);
    }
}
