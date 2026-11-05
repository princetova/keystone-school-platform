<?php

use App\Models\AdmissionsApplicantProfile;
use App\Models\StudentRecord;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

it('protects staff issuance and student workspace routes from guests', function () {
    $this->get('/staff/student-activations')->assertRedirect('/login');
    $this->post('/staff/student-activations', [])->assertRedirect('/login');
    $this->get('/student')->assertRedirect('/login');
});

it('rejects unverified and unauthorized users from account issuance', function () {
    $unauthorized = User::factory()->create(['can_issue_student_activations' => false]);
    $this->actingAs($unauthorized)->get('/staff/student-activations')->assertForbidden();

    $unverifiedIssuer = User::factory()->unverified()->create(['can_issue_student_activations' => true]);
    $this->actingAs($unverifiedIssuer)->get('/staff/student-activations')
        ->assertRedirect(route('verification.notice'));

    $verifiedIssuer = User::factory()->create(['can_issue_student_activations' => true]);
    $this->actingAs($verifiedIssuer)->get('/staff/student-activations')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('student/ActivationDesk'));
});

it('prevents applicants and unrelated accounts from entering the student workspace', function () {
    $applicant = User::factory()->create();
    AdmissionsApplicantProfile::create(['user_id' => $applicant->id]);
    $this->actingAs($applicant)->get('/student')->assertForbidden();

    $unrelated = User::factory()->create();
    $this->actingAs($unrelated)->get('/student')->assertForbidden();
});

it('enforces student record isolation through the policy and workspace query', function () {
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();
    $firstRecord = StudentRecord::create([
        'student_reference' => 'KS/KJ/26/0001',
        'first_name' => 'First',
        'last_name' => 'Student',
        'registration_number' => 'KS/KJ/26/0001',
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'registration_sequence' => 1,
        'parent_registered_phone' => '08011111111',
        'name' => $firstUser->name,
        'email' => $firstUser->email,
        'verified_at' => now(),
        'user_id' => $firstUser->id,
        'activated_at' => now(),
    ]);
    $secondRecord = StudentRecord::create([
        'student_reference' => 'KS/KJ/26/0002',
        'first_name' => 'Second',
        'last_name' => 'Student',
        'registration_number' => 'KS/KJ/26/0002',
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'registration_sequence' => 2,
        'parent_registered_phone' => '08022222222',
        'name' => $secondUser->name,
        'email' => $secondUser->email,
        'verified_at' => now(),
        'user_id' => $secondUser->id,
        'activated_at' => now(),
    ]);

    expect($firstUser->can('view', $firstRecord))->toBeTrue()
        ->and($firstUser->can('view', $secondRecord))->toBeFalse();

    $this->actingAs($firstUser)->get('/student')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('student.registration_number', 'KS/KJ/26/0001')
            ->missing('student.email'));
});
