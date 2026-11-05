<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\TeachingAssignmentEvent;
use App\Models\User;
use Illuminate\Database\QueryException;
use Inertia\Testing\AssertableInertia as Assert;

function teachingAssignmentManager(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'email_verified_at' => now(),
        'can_provision_teacher_accounts' => false,
        'can_manage_teaching_assignments' => true,
        'can_manage_academic_enrollment' => false,
    ], $attributes));
}

/** @return array{record: TeacherRecord, user: User} */
function activeTeacherRecord(User $verifier, string $email = 'assigned.teacher@example.test'): array
{
    $user = User::factory()->create(['email' => $email]);
    $record = TeacherRecord::query()->create([
        'user_id' => $user->id,
        'first_name' => 'Chidi',
        'last_name' => 'Nwosu',
        'email' => $email,
        'verified_by_user_id' => $verifier->id,
        'verified_at' => now(),
        'activated_at' => now(),
    ]);

    return ['record' => $record, 'user' => $user];
}

/** @return array{session: AcademicSession, grade: SchoolGrade, second_grade: SchoolGrade, offering: AcademicOffering, second_offering: AcademicOffering, unrelated_offering: AcademicOffering} */
function teachingCatalogue(User $manager): array
{
    $session = AcademicSession::query()->create([
        'name' => '2026/2027',
        'current_marker' => 1,
        'created_by_user_id' => $manager->id,
        'updated_by_user_id' => $manager->id,
    ]);
    $grade = SchoolGrade::query()->create([
        'name' => 'Junior Secondary One',
        'code' => 'JS1',
        'sort_order' => 1,
        'created_by_user_id' => $manager->id,
    ]);
    $secondGrade = SchoolGrade::query()->create([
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

    return [
        'session' => $session,
        'grade' => $grade,
        'second_grade' => $secondGrade,
        'offering' => AcademicOffering::query()->create([
            'academic_session_id' => $session->id,
            'school_grade_id' => $grade->id,
            'subject_id' => $english->id,
            'created_by_user_id' => $manager->id,
        ]),
        'second_offering' => AcademicOffering::query()->create([
            'academic_session_id' => $session->id,
            'school_grade_id' => $grade->id,
            'subject_id' => $mathematics->id,
            'created_by_user_id' => $manager->id,
        ]),
        'unrelated_offering' => AcademicOffering::query()->create([
            'academic_session_id' => $session->id,
            'school_grade_id' => $secondGrade->id,
            'subject_id' => $english->id,
            'created_by_user_id' => $manager->id,
        ]),
    ];
}

function teachingStudent(User $manager, int $sequence, AcademicSession $session, SchoolGrade $grade): StudentRecord
{
    $number = 'KS/KJ/26/'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    $record = StudentRecord::query()->create([
        'student_reference' => $number,
        'first_name' => 'Learner',
        'last_name' => 'Number '.$sequence,
        'registration_number' => $number,
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'registration_sequence' => $sequence,
        'parent_registered_phone' => '080'.str_pad((string) $sequence, 8, '0', STR_PAD_LEFT),
        'name' => 'Learner Number '.$sequence,
        'email' => "teacher.scope.student{$sequence}@example.test",
        'verified_at' => now(),
    ]);
    StudentEnrollment::query()->create([
        'student_record_id' => $record->id,
        'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id,
        'status' => StudentEnrollment::STATUS_ENROLLED,
        'current_marker' => 1,
        'created_by_user_id' => $manager->id,
    ]);

    return $record;
}

it('separates teacher provisioning assignment management and academic management capabilities', function () {
    $assignmentManager = teachingAssignmentManager();
    $provisioner = User::factory()->create([
        'can_provision_teacher_accounts' => true,
        'can_manage_teaching_assignments' => false,
        'can_manage_academic_enrollment' => false,
    ]);

    $this->actingAs($assignmentManager)->get('/staff/teachers')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('staff/TeacherAdministration')
            ->where('permissions.can_provision', false)
            ->where('permissions.can_manage_assignments', true));
    $this->actingAs($assignmentManager)->post('/staff/teachers', [])->assertForbidden();
    $this->actingAs($assignmentManager)->get('/staff/academics')->assertForbidden();

    $this->actingAs($provisioner)->get('/staff/teachers')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('permissions.can_provision', true)
            ->where('permissions.can_manage_assignments', false));
    $this->actingAs($provisioner)->post('/staff/teaching-assignments', [])->assertForbidden();
});

it('records assignments prevents duplicates and preserves correction and revocation history', function () {
    $manager = teachingAssignmentManager();
    ['record' => $teacher] = activeTeacherRecord($manager);
    ['offering' => $offering, 'second_offering' => $secondOffering] = teachingCatalogue($manager);

    $this->actingAs($manager)->post('/staff/teaching-assignments', [
        'teacher_record_id' => $teacher->id,
        'academic_offering_id' => $offering->id,
        'reason' => 'Approved teaching allocation.',
    ])->assertSessionHasNoErrors()->assertRedirect('/staff/teachers');

    $assignment = TeachingAssignment::query()->firstOrFail();
    expect($assignment->status)->toBe(TeachingAssignment::STATUS_ASSIGNED)
        ->and($assignment->current_marker)->toBe(1)
        ->and(TeachingAssignmentEvent::query()->count())->toBe(1);

    $this->actingAs($manager)->post('/staff/teaching-assignments', [
        'teacher_record_id' => $teacher->id,
        'academic_offering_id' => $offering->id,
    ])->assertSessionHasErrors('academic_offering_id');

    expect(fn () => TeachingAssignment::query()->create([
        'teacher_record_id' => $teacher->id,
        'academic_offering_id' => $offering->id,
        'status' => TeachingAssignment::STATUS_ASSIGNED,
        'current_marker' => 1,
        'assigned_at' => now(),
        'created_by_user_id' => $manager->id,
    ]))->toThrow(QueryException::class);

    $this->actingAs($manager)->put('/staff/teaching-assignments/'.$assignment->id, [
        'academic_offering_id' => $secondOffering->id,
        'reason' => 'Corrected the approved subject allocation.',
    ])->assertSessionHasNoErrors()->assertRedirect('/staff/teachers');

    $old = $assignment->fresh();
    $replacement = TeachingAssignment::query()->where('current_marker', 1)->firstOrFail();
    expect($old->status)->toBe(TeachingAssignment::STATUS_CORRECTED)
        ->and($old->current_marker)->toBeNull()
        ->and($old->superseded_by_assignment_id)->toBe($replacement->id)
        ->and($replacement->academic_offering_id)->toBe($secondOffering->id)
        ->and(TeachingAssignment::query()->count())->toBe(2)
        ->and(TeachingAssignmentEvent::query()->count())->toBe(2);

    $this->actingAs($manager)->delete('/staff/teaching-assignments/'.$replacement->id, [
        'reason' => 'Approved withdrawal from this teaching allocation.',
    ])->assertSessionHasNoErrors()->assertRedirect('/staff/teachers');

    expect($replacement->fresh()->status)->toBe(TeachingAssignment::STATUS_REVOKED)
        ->and($replacement->fresh()->current_marker)->toBeNull()
        ->and(TeachingAssignmentEvent::query()->count())->toBe(3);

    $event = TeachingAssignmentEvent::query()->firstOrFail();
    expect(fn () => $event->update(['reason' => 'Rewritten']))
        ->toThrow(LogicException::class, 'Teaching assignment events are immutable.');
    expect(fn () => $event->delete())
        ->toThrow(LogicException::class, 'Teaching assignment events are immutable.');
});

it('limits the teacher workspace to active current-session assignments and matching student rosters', function () {
    $manager = teachingAssignmentManager();
    ['record' => $teacher, 'user' => $teacherUser] = activeTeacherRecord($manager);
    $catalogue = teachingCatalogue($manager);
    $authorizedStudent = teachingStudent($manager, 1, $catalogue['session'], $catalogue['grade']);
    $unrelatedStudent = teachingStudent($manager, 2, $catalogue['session'], $catalogue['second_grade']);

    $assignment = TeachingAssignment::query()->create([
        'teacher_record_id' => $teacher->id,
        'academic_offering_id' => $catalogue['offering']->id,
        'status' => TeachingAssignment::STATUS_ASSIGNED,
        'current_marker' => 1,
        'assigned_at' => now(),
        'created_by_user_id' => $manager->id,
    ]);
    TeachingAssignment::query()->create([
        'teacher_record_id' => $teacher->id,
        'academic_offering_id' => $catalogue['unrelated_offering']->id,
        'status' => TeachingAssignment::STATUS_REVOKED,
        'current_marker' => null,
        'assigned_at' => now()->subDay(),
        'revoked_at' => now(),
        'created_by_user_id' => $manager->id,
    ]);

    $this->actingAs($teacherUser)->get('/teacher')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('teacher/Dashboard')
            ->where('teacher.first_name', 'Chidi')
            ->where('current_session.name', '2026/2027')
            ->has('assignments', 1)
            ->where('assignments.0.subject.name', 'English Language')
            ->where('assignments.0.grade.name', 'Junior Secondary One')
            ->has('classes', 1)
            ->where('classes.0.students.0.name', 'Learner Number 1')
            ->where('classes.0.students.0.registration_number', $authorizedStudent->registration_number)
            ->missing('classes.0.students.0.parent_registered_phone')
            ->where('classes.0.students', fn ($students) => collect($students)
                ->doesntContain(fn (array $student): bool => $student['registration_number'] === $unrelatedStudent->registration_number)));

    $assignment->forceFill([
        'status' => TeachingAssignment::STATUS_REVOKED,
        'current_marker' => null,
        'revoked_at' => now(),
    ])->save();

    $this->actingAs($teacherUser)->get('/teacher')
        ->assertInertia(fn (Assert $page) => $page
            ->where('assignments', [])
            ->where('classes', []));
});

it('blocks unauthenticated unrelated and deactivated identities from the teacher workspace', function () {
    $this->get('/teacher')->assertRedirect('/login');
    $this->actingAs(User::factory()->create())->get('/teacher')->assertForbidden();

    $manager = teachingAssignmentManager();
    ['record' => $teacher, 'user' => $teacherUser] = activeTeacherRecord($manager, 'deactivated.teacher@example.test');
    $teacher->update(['deactivated_at' => now()]);
    $this->actingAs($teacherUser)->get('/teacher')->assertForbidden();
});
