<?php

namespace App\Http\Controllers\Admissions;

use App\Http\Controllers\Controller;
use App\Models\AdmissionsApplicantProfile;
use App\Models\AdmissionsInterest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class AdmissionsInterestController extends Controller
{
    public function show(Request $request): Response
    {
        $profile = $this->profileFor($request);
        $interest = AdmissionsInterest::query()
            ->where('admissions_applicant_profile_id', $profile->id)
            ->first();

        return Inertia::render('admissions/InterestWorkspace', [
            'applicant' => [
                'name' => $request->user()->name,
                'email' => $request->user()->email,
            ],
            'interest' => $interest ? [
                'programme_interest' => $interest->programme_interest,
                'message' => $interest->message,
                'status' => $interest->status,
                'updated_at' => $interest->updated_at?->toIso8601String(),
                'submitted_at' => $interest->submitted_at?->toIso8601String(),
            ] : null,
        ]);
    }

    public function saveDraft(Request $request): RedirectResponse
    {
        $profile = $this->profileFor($request);
        $data = $request->validate([
            'programme_interest' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:1500'],
        ]);

        $canEdit = $this->persist($profile->id, $data, submit: false);

        if (! $canEdit) {
            return back()->withErrors(['status' => 'This request has already been submitted and cannot be edited.']);
        }

        return redirect()->route('admissions.interest.show');
    }

    public function submit(Request $request): RedirectResponse
    {
        $profile = $this->profileFor($request);
        $data = $request->validate([
            'programme_interest' => ['required', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:1500'],
        ]);

        // Repeated submission is intentionally idempotent; submitted data cannot change.
        $this->persist($profile->id, $data, submit: true);

        return redirect()->route('admissions.interest.show');
    }

    private function profileFor(Request $request): AdmissionsApplicantProfile
    {
        $profile = AdmissionsApplicantProfile::query()
            ->where('user_id', $request->user()->getAuthIdentifier())
            ->first();

        if ($profile === null) {
            abort(403, 'Only verified admissions applicants can access this workspace.');
        }

        return $profile;
    }

    /**
     * One request per applicant for this first approved slice. Serializing on the
     * existing profile row protects first-create and double-submit races.
     */
    /**
     * @param  array{programme_interest?: string|null, message?: string|null}  $data
     */
    private function persist(int $profileId, array $data, bool $submit): bool
    {
        return DB::transaction(function () use ($profileId, $data, $submit): bool {
            AdmissionsApplicantProfile::query()->whereKey($profileId)->lockForUpdate()->firstOrFail();
            $interest = AdmissionsInterest::query()
                ->where('admissions_applicant_profile_id', $profileId)
                ->first();

            if ($interest?->status === 'submitted') {
                return false;
            }

            $interest ??= new AdmissionsInterest(['admissions_applicant_profile_id' => $profileId]);
            $interest->programme_interest = $data['programme_interest'] ?? null;
            $interest->message = $data['message'] ?? null;
            $interest->status = $submit ? 'submitted' : 'draft';
            $interest->submitted_at = $submit ? now() : null;
            $interest->save();

            return true;
        }, attempts: 3);
    }
}
