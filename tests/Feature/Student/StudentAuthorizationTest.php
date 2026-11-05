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

it('renders only the authenticated students verified identity and honest availability states', function () {
    $student = User::factory()->create();
    StudentRecord::create([
        'student_reference' => 'KS/KS/26/0042',
        'first_name' => 'Adaeze',
        'last_name' => 'Okafor',
        'registration_number' => 'KS/KS/26/0042',
        'admission_section' => 'senior',
        'admission_year' => 2026,
        'registration_sequence' => 42,
        'parent_registered_phone' => '08012345678',
        'name' => $student->name,
        'email' => $student->email,
        'verified_at' => now(),
        'user_id' => $student->id,
        'activated_at' => now(),
    ]);

    $this->actingAs($student)->get('/student')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('student/Dashboard')
            ->where('student.first_name', 'Adaeze')
            ->where('student.last_name', 'Okafor')
            ->where('student.full_name', 'Adaeze Okafor')
            ->where('student.registration_number', 'KS/KS/26/0042')
            ->where('student.admission_section', 'senior')
            ->where('student.admission_year', 2026)
            ->where('academic_context.grade.status', 'not_assigned')
            ->where('academic_context.grade.label', null)
            ->where('academic_context.session.status', 'not_available')
            ->where('academic_context.session.label', null)
            ->where('academic_overview.subjects.status', 'not_connected')
            ->where('academic_overview.subjects.count', null)
            ->where('academic_overview.assignments.status', 'not_connected')
            ->where('academic_overview.assignments.count', null)
            ->where('academic_overview.activities.status', 'not_connected')
            ->where('academic_overview.activities.count', null)
            ->missing('student.email')
            ->missing('student.parent_registered_phone'));

    $this->actingAs($student)->get('/settings/profile')->assertOk();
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
            ->component('student/Dashboard')
            ->where('student.registration_number', 'KS/KJ/26/0001')
            ->missing('student.email'));
});
