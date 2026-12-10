<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array{admin: User, session: AcademicSession} */
function unifiedAdminFixture(array $attributes = []): array
{
    $admin = User::factory()->create(array_merge([
        'name' => 'Kemi Adebayo',
        'email' => 'unified.admin@example.test',
        'email_verified_at' => now(),
        'can_access_administrative_portal' => true,
        'can_manage_academic_enrollment' => true,
        'can_approve_examinations' => true,
        'can_manage_website_content' => true,
    ], $attributes));
    $session = AcademicSession::query()->create([
        'name' => '2026/2027',
        'current_marker' => 1,
        'created_by_user_id' => $admin->id,
        'updated_by_user_id' => $admin->id,
    ]);

    return ['admin' => $admin, 'session' => $session];
}

it('renders a capability-scoped administrative overview from real records', function () {
    $fixture = unifiedAdminFixture();
    $grade = SchoolGrade::query()->create([
        'name' => 'Senior Secondary One',
        'code' => 'SS1',
        'sort_order' => 4,
        'created_by_user_id' => $fixture['admin']->id,
    ]);
    $subject = Subject::query()->create([
        'name' => 'English Language',
        'code' => 'ENG',
        'created_by_user_id' => $fixture['admin']->id,
    ]);
    $offering = AcademicOffering::query()->create([
        'academic_session_id' => $fixture['session']->id,
        'school_grade_id' => $grade->id,
        'subject_id' => $subject->id,
        'created_by_user_id' => $fixture['admin']->id,
    ]);
    $student = StudentRecord::query()->create([
        'student_reference' => 'KS/KS/26/0001',
        'first_name' => 'Ada',
        'last_name' => 'Okafor',
        'registration_number' => 'KS/KS/26/0001',
        'admission_section' => 'senior',
        'admission_year' => 2026,
        'registration_sequence' => 1,
        'parent_registered_phone' => '08000000001',
        'name' => 'Ada Okafor',
        'email' => 'admin.portal.student@example.test',
        'verified_at' => now(),
        'verified_by_user_id' => $fixture['admin']->id,
    ]);
    StudentEnrollment::query()->create([
        'student_record_id' => $student->id,
        'academic_session_id' => $fixture['session']->id,
        'school_grade_id' => $grade->id,
        'status' => StudentEnrollment::STATUS_ENROLLED,
        'current_marker' => 1,
        'created_by_user_id' => $fixture['admin']->id,
    ]);

    $this->actingAs($fixture['admin'])->get('/admin')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Portal')
            ->where('administrator.name', 'Kemi Adebayo')
            ->where('current_session.name', '2026/2027')
            ->where('overview.students.primary', 1)
            ->where('overview.academics.secondary', 1)
            ->where('modules', fn ($modules) => collect($modules)->contains(fn (array $module): bool => $module['href'] === '/staff/academics'))
            ->where('modules', fn ($modules) => collect($modules)->contains(fn (array $module): bool => $module['href'] === '/staff/examinations'))
            ->missing('overview.students.reason'));
});

it('keeps administrative access separate from staff capabilities and public registration', function () {
    $ordinaryStaff = User::factory()->create([
        'email_verified_at' => now(),
        'can_manage_academic_enrollment' => true,
    ]);
    $this->actingAs($ordinaryStaff)->get('/admin')->assertForbidden();

    $admin = User::factory()->create([
        'email_verified_at' => now(),
        'can_access_administrative_portal' => true,
    ]);
    $this->actingAs($admin)->get('/admin')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Portal')
            ->has('modules', 1)
            ->where('modules.0.href', '/staff')
            ->where('modules.0.enabled', true));

    $this->post('/logout');
    $this->post(route('register.store'), [
        'name' => 'Public Applicant',
        'email' => 'public.admin.claim@example.test',
        'password' => 'A-secure-applicant-password-2026!',
        'password_confirmation' => 'A-secure-applicant-password-2026!',
        'registration_intent' => 'admissions',
        'applicant_account_acknowledged' => true,
        'can_access_administrative_portal' => true,
    ])->assertRedirect(route('admissions.account'));

    expect(User::query()->where('email', 'public.admin.claim@example.test')->value('can_access_administrative_portal'))->toBeFalse();
});

it('protects the administrative portal from guests and unverified administrators', function () {
    $this->get('/admin')->assertRedirect('/login');

    $unverified = User::factory()->unverified()->create(['can_access_administrative_portal' => true]);
    $this->actingAs($unverified)->get('/admin')->assertRedirect(route('verification.notice'));
});
