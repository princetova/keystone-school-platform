<?php

use App\Models\AdmissionsApplicantProfile;
use App\Models\AdmissionsInterest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function verifiedInterestApplicant(): User
{
    $user = User::factory()->create(['email_verified_at' => now()]);
    AdmissionsApplicantProfile::create(['user_id' => $user->id]);

    return $user;
}

it('requires sign-in to read or write admissions interest', function () {
    $this->get('/admissions/interest')->assertRedirect('/login');
    $this->post('/admissions/interest/draft', [])->assertRedirect('/login');
    $this->post('/admissions/interest/submit', [])->assertRedirect('/login');
});

it('rejects an authenticated account with no applicant profile', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($user)->get('/admissions/interest')->assertForbidden();
    $this->actingAs($user)->post('/admissions/interest/draft', [])->assertForbidden();
    $this->actingAs($user)->post('/admissions/interest/submit', ['programme_interest' => 'Secondary education'])->assertForbidden();
});

it('requires verified email when Phase 02D2 verification is enabled', function () {
    $user = verifiedInterestApplicant();
    $user->forceFill(['email_verified_at' => null])->save();
    $this->actingAs($user)->get('/admissions/interest')->assertRedirect(route('verification.notice'));
});

it('shows a private empty workspace to an eligible applicant', function () {
    $this->actingAs(verifiedInterestApplicant())->get('/admissions/interest')->assertOk();
    $this->assertDatabaseCount('admissions_interests', 0);
});

it('saves and updates one draft for the current applicant', function () {
    $user = verifiedInterestApplicant();
    $this->actingAs($user)->post('/admissions/interest/draft', [
        'programme_interest' => 'Junior Secondary', 'message' => 'Please contact me about entry.',
        'status' => 'submitted', 'admissions_applicant_profile_id' => 99999,
    ])->assertSessionHasNoErrors()->assertRedirect(route('admissions.interest.show'));

    $interest = AdmissionsInterest::firstOrFail();
    expect($interest->status)->toBe('draft');
    expect($interest->submitted_at)->toBeNull();
    expect($interest->applicantProfile->user_id)->toBe($user->id);

    $this->actingAs($user)->post('/admissions/interest/draft', [
        'programme_interest' => 'Senior Secondary', 'message' => 'Updated request',
    ])->assertSessionHasNoErrors();

    $this->assertDatabaseCount('admissions_interests', 1);
    expect($interest->fresh()->programme_interest)->toBe('Senior Secondary');
});

it('validates required submission information and marks a request submitted', function () {
    $user = verifiedInterestApplicant();
    $this->actingAs($user)->post('/admissions/interest/submit', ['programme_interest' => ''])
        ->assertSessionHasErrors('programme_interest');
    $this->assertDatabaseCount('admissions_interests', 0);

    $this->actingAs($user)->post('/admissions/interest/submit', [
        'programme_interest' => 'Secondary Education', 'message' => 'Please advise on entry steps.',
    ])->assertSessionHasNoErrors()->assertRedirect(route('admissions.interest.show'));

    $interest = AdmissionsInterest::firstOrFail();
    expect($interest->status)->toBe('submitted');
    expect($interest->submitted_at)->not->toBeNull();
});

it('prevents edits after submission and makes repeated submit safe', function () {
    $user = verifiedInterestApplicant();
    $this->actingAs($user)->post('/admissions/interest/submit', ['programme_interest' => 'Secondary']);
    $original = AdmissionsInterest::firstOrFail();
    $submittedAt = $original->submitted_at->toIso8601String();

    $this->actingAs($user)->post('/admissions/interest/draft', ['programme_interest' => 'Tampered'])
        ->assertSessionHasErrors('status');
    $this->actingAs($user)->post('/admissions/interest/submit', ['programme_interest' => 'Tampered'])
        ->assertSessionHasNoErrors();

    $this->assertDatabaseCount('admissions_interests', 1);
    expect($original->fresh()->programme_interest)->toBe('Secondary');
    expect($original->fresh()->submitted_at->toIso8601String())->toBe($submittedAt);
});

it('keeps applicant interests isolated between accounts', function () {
    $first = verifiedInterestApplicant();
    $second = verifiedInterestApplicant();

    $this->actingAs($first)->post('/admissions/interest/draft', ['programme_interest' => 'First']);
    $this->actingAs($second)->post('/admissions/interest/draft', [
        'programme_interest' => 'Second', 'admissions_applicant_profile_id' => $first->id,
    ]);

    $this->assertDatabaseCount('admissions_interests', 2);
    $firstRecord = AdmissionsInterest::query()->whereHas('applicantProfile', fn ($q) => $q->where('user_id', $first->id))->firstOrFail();
    expect($firstRecord->programme_interest)->toBe('First');
});

it('limits free text to reduce abuse and storage risks', function () {
    $this->actingAs(verifiedInterestApplicant())->post('/admissions/interest/draft', [
        'programme_interest' => str_repeat('A', 121),
        'message' => str_repeat('x', 1501),
    ])->assertSessionHasErrors(['programme_interest', 'message']);
    $this->assertDatabaseCount('admissions_interests', 0);
});
