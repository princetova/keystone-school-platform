<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/**
 * @return array{
 *     student_user: User,
 *     other_user: User,
 *     own_offering: AcademicOffering,
 *     second_own_offering: AcademicOffering,
 *     other_offering: AcademicOffering
 * }
 */
function phase03d1AcademicFixture(): array
{
    $manager = User::factory()->create();
    $studentUser = User::factory()->create();
    $otherUser = User::factory()->create();
    $teacherUser = User::factory()->create();

    $session = AcademicSession::query()->create([
        'name' => '2026/2027',
        'starts_on' => '2026-09-01',
        'current_marker' => 1,
        'created_by_user_id' => $manager->id,
        'updated_by_user_id' => $manager->id,
    ]);
    $ownGrade = SchoolGrade::query()->create([
        'name' => 'Junior Secondary One',
        'code' => 'JS1',
        'sort_order' => 1,
        'created_by_user_id' => $manager->id,
    ]);
    $otherGrade = SchoolGrade::query()->create([
        'name' => 'Junior Secondary Two',
        'code' => 'JS2',
        'sort_order' => 2,
        'created_by_user_id' => $manager->id,
    ]);
    $english = Subject::query()->create([
        'name' => 'English Language',
        'code' => 'ENG',
        'created_by_user_id' => $manager->id,
    ]);
    $mathematics = Subject::query()->create([
        'name' => 'Mathematics',
        'code' => 'MTH',
        'created_by_user_id' => $manager->id,
    ]);
    $physics = Subject::query()->create([
        'name' => 'Physics',
        'code' => 'PHY',
        'created_by_user_id' => $manager->id,
    ]);

    $ownOffering = AcademicOffering::query()->create([
        'academic_session_id' => $session->id,
        'school_grade_id' => $ownGrade->id,
        'subject_id' => $english->id,
        'created_by_user_id' => $manager->id,
    ]);
    $secondOwnOffering = AcademicOffering::query()->create([
        'academic_session_id' => $session->id,
        'school_grade_id' => $ownGrade->id,
        'subject_id' => $mathematics->id,
        'created_by_user_id' => $manager->id,
    ]);
    $otherOffering = AcademicOffering::query()->create([
        'academic_session_id' => $session->id,
        'school_grade_id' => $otherGrade->id,
        'subject_id' => $physics->id,
        'created_by_user_id' => $manager->id,
    ]);

    $studentRecord = phase03d1StudentRecord($studentUser, 51, 'Adaeze', 'Okafor');
    $otherRecord = phase03d1StudentRecord($otherUser, 52, 'Bola', 'Adebayo');

    foreach ([[$studentRecord, $ownGrade], [$otherRecord, $otherGrade]] as [$record, $grade]) {
        StudentEnrollment::query()->create([
            'student_record_id' => $record->id,
            'academic_session_id' => $session->id,
            'school_grade_id' => $grade->id,
            'status' => StudentEnrollment::STATUS_ENROLLED,
            'current_marker' => 1,
            'effective_on' => '2026-09-01',
            'created_by_user_id' => $manager->id,
        ]);
    }

    $teacher = TeacherRecord::query()->create([
        'user_id' => $teacherUser->id,
        'first_name' => 'Chidi',
        'last_name' => 'Nwosu',
        'email' => $teacherUser->email,
        'verified_by_user_id' => $manager->id,
        'verified_at' => now(),
        'activated_at' => now(),
    ]);
    TeachingAssignment::query()->create([
        'teacher_record_id' => $teacher->id,
        'academic_offering_id' => $ownOffering->id,
        'status' => TeachingAssignment::STATUS_ASSIGNED,
        'current_marker' => 1,
        'assigned_at' => now(),
        'created_by_user_id' => $manager->id,
    ]);

    return [
        'student_user' => $studentUser,
        'other_user' => $otherUser,
        'own_offering' => $ownOffering,
        'second_own_offering' => $secondOwnOffering,
        'other_offering' => $otherOffering,
    ];
}

function phase03d1StudentRecord(
    User $user,
    int $sequence,
    string $firstName,
    string $lastName,
): StudentRecord {
    $registration = 'KS/KJ/26/'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);

    return StudentRecord::query()->create([
        'student_reference' => $registration,
        'first_name' => $firstName,
        'last_name' => $lastName,
        'registration_number' => $registration,
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'registration_sequence' => $sequence,
        'parent_registered_phone' => '080'.str_pad((string) $sequence, 8, '0', STR_PAD_LEFT),
        'name' => $firstName.' '.$lastName,
        'email' => $user->email,
        'verified_at' => now(),
        'user_id' => $user->id,
        'activated_at' => now(),
    ]);
}

it('protects every student academic route from unauthenticated access', function () {
    $this->get('/student/academics')->assertRedirect('/login');
    $this->get('/student/academics/subjects/1')->assertRedirect('/login');
    $this->get('/student/assignments')->assertRedirect('/login');
});

it('renders only the authenticated students verified subjects and teacher connections', function () {
    $fixture = phase03d1AcademicFixture();

    $this->actingAs($fixture['student_user'])->get('/student/academics')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('student/Academics')
            ->where('student.full_name', 'Adaeze Okafor')
            ->where('academic_context.grade.label', 'Junior Secondary One')
            ->where('academic_context.session.label', '2026/2027')
            ->has('subjects', 2)
            ->where('subjects.0.name', 'English Language')
            ->where('subjects.0.teachers.0.name', 'Chidi Nwosu')
            ->where('subjects.1.name', 'Mathematics')
            ->where('subjects.1.teachers', [])
            ->has('enrollment_history', 1)
            ->where('enrollment_history.0.is_current', true)
            ->where('availability.timetable', 'not_available')
            ->where('availability.learning_materials', 'not_available')
            ->missing('student.email')
            ->missing('student.parent_registered_phone'));
});

it('denies subject route tampering outside the students verified enrollment', function () {
    $fixture = phase03d1AcademicFixture();

    $this->actingAs($fixture['student_user'])
        ->get('/student/academics/subjects/'.$fixture['own_offering']->id)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('student/Subject')
            ->where('subject.name', 'English Language')
            ->where('subject.teachers.0.name', 'Chidi Nwosu')
            ->where('resources.status', 'not_available')
            ->where('resources.items', []));

    $this->actingAs($fixture['student_user'])
        ->get('/student/academics/subjects/'.$fixture['other_offering']->id)
        ->assertForbidden();
});

it('isolates academic subject lists between students in different grades', function () {
    $fixture = phase03d1AcademicFixture();

    $this->actingAs($fixture['other_user'])->get('/student/academics')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('student.full_name', 'Bola Adebayo')
            ->where('academic_context.grade.label', 'Junior Secondary Two')
            ->has('subjects', 1)
            ->where('subjects.0.name', 'Physics')
            ->missing('subjects.1'));
});

it('keeps student homework unavailable until a dedicated publishing workflow exists', function () {
    $fixture = phase03d1AcademicFixture();

    $this->actingAs($fixture['student_user'])->get('/student/assignments')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('student/Assignments')
            ->where('assignments.status', 'not_available')
            ->where('assignments.items', [])
            ->where('academic_context.grade.label', 'Junior Secondary One'));
});

it('enriches the dashboard from authorized enrollment without changing examination access', function () {
    $fixture = phase03d1AcademicFixture();

    $this->actingAs($fixture['student_user'])->get('/student')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('student/Dashboard')
            ->where('academic_overview.subjects.status', 'available')
            ->where('academic_overview.subjects.count', 2)
            ->where('academic_overview.assignments.status', 'not_available')
            ->where('subjects.0.offering_id', $fixture['own_offering']->id)
            ->where('subjects.0.teachers.0.name', 'Chidi Nwosu')
            ->where('upcoming_examinations', []));
});
