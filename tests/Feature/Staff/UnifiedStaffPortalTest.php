<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\SchoolGrade;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array{teacher: TeacherRecord, user: User, session: AcademicSession} */
function unifiedStaffTeacherFixture(): array
{
    $user = User::factory()->create([
        'name' => 'Amara Eze',
        'email' => 'unified.staff.teacher@example.test',
        'email_verified_at' => now(),
    ]);
    $teacher = TeacherRecord::query()->create([
        'user_id' => $user->id,
        'first_name' => 'Amara',
        'last_name' => 'Eze',
        'email' => $user->email,
        'verified_by_user_id' => $user->id,
        'verified_at' => now(),
        'activated_at' => now(),
    ]);
    $session = AcademicSession::query()->create([
        'name' => '2026/2027',
        'current_marker' => 1,
        'created_by_user_id' => $user->id,
        'updated_by_user_id' => $user->id,
    ]);

    return ['teacher' => $teacher, 'user' => $user, 'session' => $session];
}

it('presents an active teacher with current authorized work without exposing student roster data', function () {
    $fixture = unifiedStaffTeacherFixture();
    $grade = SchoolGrade::query()->create([
        'name' => 'Junior Secondary One',
        'code' => 'JS1',
        'sort_order' => 1,
        'created_by_user_id' => $fixture['user']->id,
    ]);
    $subject = Subject::query()->create([
        'name' => 'English Language',
        'code' => 'ENG',
        'created_by_user_id' => $fixture['user']->id,
    ]);
    $offering = AcademicOffering::query()->create([
        'academic_session_id' => $fixture['session']->id,
        'school_grade_id' => $grade->id,
        'subject_id' => $subject->id,
        'created_by_user_id' => $fixture['user']->id,
    ]);
    TeachingAssignment::query()->create([
        'teacher_record_id' => $fixture['teacher']->id,
        'academic_offering_id' => $offering->id,
        'status' => TeachingAssignment::STATUS_ASSIGNED,
        'current_marker' => 1,
        'assigned_at' => now(),
        'created_by_user_id' => $fixture['user']->id,
    ]);

    $this->actingAs($fixture['user'])->get('/staff')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('staff/Portal')
            ->where('staff.name', 'Amara Eze')
            ->where('current_session.name', '2026/2027')
            ->where('assignments.0.subject', 'English Language')
            ->where('classes.0.grade', 'Junior Secondary One')
            ->where('modules', fn ($modules) => collect($modules)->contains(fn (array $module): bool => $module['href'] === '/teacher/assignments'))
            ->missing('classes.0.students')
            ->missing('assignments.0.student'));
});

it('limits a capability-only staff member to existing authorized modules', function () {
    $manager = User::factory()->create([
        'email_verified_at' => now(),
        'can_manage_learning_library' => true,
    ]);

    $this->actingAs($manager)->get('/staff')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('staff/Portal')
            ->where('staff.is_teacher', false)
            ->where('assignments', [])
            ->where('classes', [])
            ->where('modules', fn ($modules) => collect($modules)->contains(fn (array $module): bool => $module['href'] === '/staff/library'))
            ->where('modules', fn ($modules) => collect($modules)->doesntContain(fn (array $module): bool => $module['href'] === '/teacher/assignments')));

    $ordinary = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($ordinary)->get('/staff')->assertForbidden();
    $this->post('/logout');
    $this->get('/staff')->assertRedirect('/login');
});

it('preserves the existing teacher dashboard route and authorization boundary', function () {
    $fixture = unifiedStaffTeacherFixture();

    $this->actingAs($fixture['user'])->get('/teacher')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('teacher/Dashboard')
            ->where('teacher.first_name', 'Amara')
            ->where('assignments', [])
            ->where('classes', []));

    $deactivated = $fixture['teacher'];
    $deactivated->update(['deactivated_at' => now()]);
    $this->actingAs($fixture['user'])->get('/staff')->assertForbidden();
    $this->actingAs($fixture['user'])->get('/teacher')->assertForbidden();
});
