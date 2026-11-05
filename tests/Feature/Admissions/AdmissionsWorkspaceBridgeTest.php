<?php

use App\Models\AdmissionsApplicantProfile;
use App\Models\AdmissionsInterest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;

uses(RefreshDatabase::class);

it('keeps an unauthenticated visitor out of the applicant dashboard', function (): void {
    $this->get('/admissions/account')->assertRedirect('/login');
});

it('rejects a verified user who does not have an applicant profile', function (): void {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $this->actingAs($user)->get('/admissions/account')->assertForbidden();
});

it('shows the verified applicant their own current preliminary interest status', function (): void {
    $user = User::factory()->create(['name' => 'Example Applicant', 'email_verified_at' => now()]);
    $profile = AdmissionsApplicantProfile::create(['user_id' => $user->id]);
    AdmissionsInterest::create([
        'admissions_applicant_profile_id' => $profile->id,
        'programme_interest' => 'Secondary',
        'message' => 'Please share admission dates.',
        'status' => 'draft',
    ]);

    $this->actingAs($user)->get('/admissions/account')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admissions/ApplicantAccount')
            ->where('applicant.name', 'Example Applicant')
            ->where('interestSummary.status', 'draft')
            ->where('interestSummary.programme_interest', 'Secondary')
            ->where('formalApplicationsEnabled', false)
            ->etc());
});

it('never exposes a different applicant enquiry in the account dashboard', function (): void {
    $first = User::factory()->create(['email_verified_at' => now()]);
    $second = User::factory()->create(['email_verified_at' => now()]);
    $firstProfile = AdmissionsApplicantProfile::create(['user_id' => $first->id]);
    AdmissionsApplicantProfile::create(['user_id' => $second->id]);
    AdmissionsInterest::create([
        'admissions_applicant_profile_id' => $firstProfile->id,
        'programme_interest' => 'PRIVATE FIRST USER VALUE',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);

    $this->actingAs($second)->get('/admissions/account')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admissions/ApplicantAccount')
            ->where('interestSummary', null)
            ->etc());
});

it('shows submitted enquiry as submitted without enabling formal applications', function (): void {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $profile = AdmissionsApplicantProfile::create(['user_id' => $user->id]);
    AdmissionsInterest::create([
        'admissions_applicant_profile_id' => $profile->id,
        'programme_interest' => 'Junior Secondary',
        'status' => 'submitted',
        'submitted_at' => now(),
    ]);

    $this->actingAs($user)->get('/admissions/account')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admissions/ApplicantAccount')
            ->where('interestSummary.status', 'submitted')
            ->where('formalApplicationsEnabled', false)
            ->etc());
});
