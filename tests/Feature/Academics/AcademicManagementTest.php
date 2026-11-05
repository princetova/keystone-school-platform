<?php

use App\Models\AcademicEnrollmentEvent;
use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\QueryException;
use Inertia\Testing\AssertableInertia as Assert;

function academicManager(array $attributes = []): User
{
    return User::factory()->create(array_merge([
        'email_verified_at' => now(),
        'can_manage_academic_enrollment' => true,
    ], $attributes));
}

function academicStudent(int $sequence, ?User $user = null): StudentRecord
{
    $number = 'KS/KJ/26/'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);

    return StudentRecord::query()->create([
        'student_reference' => $number,
        'first_name' => 'Student',
        'last_name' => 'Number '.$sequence,
        'registration_number' => $number,
        'admission_section' => 'junior',
        'admission_year' => 2026,
        'registration_sequence' => $sequence,
        'parent_registered_phone' => '080'.str_pad((string) $sequence, 8, '0', STR_PAD_LEFT),
        'name' => 'Student Number '.$sequence,
        'email' => "student{$sequence}@example.test",
        'verified_at' => now(),
        'user_id' => $user?->id,
        'activated_at' => $user === null ? null : now(),
    ]);
}

/** @return array{session: AcademicSession, grade: SchoolGrade, second_grade: SchoolGrade, subject: Subject} */
function academicCatalogue(User $manager): array
{
    return [
        'session' => AcademicSession::query()->create([
            'name' => '2026/2027',
            'current_marker' => 1,
            'created_by_user_id' => $manager->id,
            'updated_by_user_id' => $manager->id,
        ]),
        'grade' => SchoolGrade::query()->create([
            'name' => 'Approved Grade One',
            'code' => 'AG1',
            'sort_order' => 1,
            'created_by_user_id' => $manager->id,
        ]),
        'second_grade' => SchoolGrade::query()->create([
            'name' => 'Approved Grade Two',
            'code' => 'AG2',
            'sort_order' => 2,
            'created_by_user_id' => $manager->id,
        ]),
        'subject' => Subject::query()->create([
            'name' => 'Verified Subject',
            'code' => 'VS',
            'created_by_user_id' => $manager->id,
        ]),
    ];
}

it('protects every academic management route with verified explicit capability', function () {
    $this->get('/staff/academics')->assertRedirect('/login');
    $this->post('/staff/academics/sessions', [])->assertRedirect('/login');

    $unauthorized = User::factory()->create(['can_manage_academic_enrollment' => false]);
    $this->actingAs($unauthorized)->get('/staff/academics')->assertForbidden();
    $this->actingAs($unauthorized)->post('/staff/academics/grades', [])->assertForbidden();

    $unverified = academicManager(['email_verified_at' => null]);
    $this->actingAs($unverified)->get('/staff/academics')
        ->assertRedirect(route('verification.notice'));

    $manager = academicManager();
    $this->actingAs($manager)->get('/staff/academics')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('staff/AcademicManagement'));
});

it('does not allow public applicant registration to self-assign academic authority', function () {
    $this->post(route('register.store'), [
        'name' => 'Admissions Applicant',
        'email' => 'applicant.authority@example.test',
        'password' => 'A-secure-applicant-password-2026!',
        'password_confirmation' => 'A-secure-applicant-password-2026!',
        'registration_intent' => 'admissions',
        'applicant_account_acknowledged' => true,
        'can_manage_academic_enrollment' => true,
    ])->assertRedirect(route('admissions.account'));

    expect(User::query()->where('email', 'applicant.authority@example.test')->firstOrFail()
        ->can_manage_academic_enrollment)->toBeFalse();
});

it('creates only validated catalogue records and exposes them to the management desk', function () {
    $manager = academicManager();

    $this->actingAs($manager)->post('/staff/academics/sessions', [
        'name' => '2026/2027',
        'starts_on' => '',
        'ends_on' => '',
        'make_current' => true,
    ])->assertSessionHasNoErrors()->assertRedirect('/staff/academics');
    $this->actingAs($manager)->post('/staff/academics/grades', [
        'name' => 'Verified Grade',
        'code' => 'VG',
        'sort_order' => 10,
    ])->assertSessionHasNoErrors();
    $this->actingAs($manager)->post('/staff/academics/subjects', [
        'name' => 'Verified Subject',
        'code' => 'VS',
    ])->assertSessionHasNoErrors();

    $session = AcademicSession::query()->firstOrFail();
    $grade = SchoolGrade::query()->firstOrFail();
    $subject = Subject::query()->firstOrFail();
    $this->actingAs($manager)->post('/staff/academics/offerings', [
        'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id,
        'subject_id' => $subject->id,
    ])->assertSessionHasNoErrors();

    $this->assertDatabaseHas('academic_offerings', [
        'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id,
        'subject_id' => $subject->id,
    ]);
    expect(AcademicSession::query()->whereNotNull('current_marker')->count())->toBe(1);
});

it('records one verified enrollment per student and session with an immutable audit event', function () {
    $manager = academicManager();
    ['session' => $session, 'grade' => $grade, 'second_grade' => $secondGrade] = academicCatalogue($manager);
    $student = academicStudent(1);

    $payload = [
        'student_record_id' => $student->id,
        'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id,
        'effective_on' => '2026-09-01',
        'reason' => 'Verified placement record.',
    ];
    $this->actingAs($manager)->post('/staff/academics/enrollments', $payload)
        ->assertSessionHasNoErrors()->assertRedirect('/staff/academics');

    $payload['school_grade_id'] = $secondGrade->id;
    $this->actingAs($manager)->post('/staff/academics/enrollments', $payload)
        ->assertSessionHasErrors('student_record_id');

    expect(StudentEnrollment::query()->count())->toBe(1)
        ->and(AcademicEnrollmentEvent::query()->count())->toBe(1)
        ->and($student->fresh()->registration_number)->toBe('KS/KJ/26/0001');

    $event = AcademicEnrollmentEvent::query()->firstOrFail();
    expect(fn () => $event->update(['reason' => 'Rewritten']))
        ->toThrow(LogicException::class, 'Academic enrollment events are immutable.');
    expect(fn () => $event->delete())
        ->toThrow(LogicException::class, 'Academic enrollment events are immutable.');
});

it('enforces the database uniqueness boundary for competing current enrollments', function () {
    $manager = academicManager();
    ['session' => $session, 'grade' => $grade, 'second_grade' => $secondGrade] = academicCatalogue($manager);
    $student = academicStudent(2);

    StudentEnrollment::query()->create([
        'student_record_id' => $student->id,
        'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id,
        'current_marker' => 1,
        'created_by_user_id' => $manager->id,
    ]);

    expect(fn () => StudentEnrollment::query()->create([
        'student_record_id' => $student->id,
        'academic_session_id' => $session->id,
        'school_grade_id' => $secondGrade->id,
        'current_marker' => 1,
        'created_by_user_id' => $manager->id,
    ]))->toThrow(QueryException::class);
});

it('corrects a grade by superseding the prior row and preserving complete history', function () {
    $manager = academicManager();
    ['session' => $session, 'grade' => $grade, 'second_grade' => $secondGrade] = academicCatalogue($manager);
    $student = academicStudent(3);
    $enrollment = StudentEnrollment::query()->create([
        'student_record_id' => $student->id,
        'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id,
        'current_marker' => 1,
        'created_by_user_id' => $manager->id,
    ]);

    $this->actingAs($manager)->put("/staff/academics/enrollments/{$enrollment->id}", [
        'school_grade_id' => $grade->id,
        'reason' => 'Same grade is invalid.',
    ])->assertSessionHasErrors('school_grade_id');

    $this->actingAs($manager)->put("/staff/academics/enrollments/{$enrollment->id}", [
        'school_grade_id' => $secondGrade->id,
        'reason' => 'Approved placement correction.',
    ])->assertSessionHasNoErrors()->assertRedirect('/staff/academics');

    $old = $enrollment->fresh();
    $replacement = StudentEnrollment::query()->where('current_marker', 1)->firstOrFail();
    expect($old->status)->toBe(StudentEnrollment::STATUS_SUPERSEDED)
        ->and($old->current_marker)->toBeNull()
        ->and($old->superseded_by_enrollment_id)->toBe($replacement->id)
        ->and($replacement->school_grade_id)->toBe($secondGrade->id)
        ->and(StudentEnrollment::query()->count())->toBe(2);
    $this->assertDatabaseHas('academic_enrollment_events', [
        'student_record_id' => $student->id,
        'event_type' => 'grade_corrected',
        'from_school_grade_id' => $grade->id,
        'to_school_grade_id' => $secondGrade->id,
    ]);
});

it('preserves historical sessions while the student workspace follows only the verified current session', function () {
    $manager = academicManager();
    ['session' => $firstSession, 'grade' => $firstGrade, 'second_grade' => $secondGrade, 'subject' => $subject] = academicCatalogue($manager);
    $studentUser = User::factory()->create();
    $student = academicStudent(4, $studentUser);

    StudentEnrollment::query()->create([
        'student_record_id' => $student->id,
        'academic_session_id' => $firstSession->id,
        'school_grade_id' => $firstGrade->id,
        'current_marker' => 1,
        'created_by_user_id' => $manager->id,
    ]);
    $secondSession = AcademicSession::query()->create([
        'name' => '2027/2028',
        'created_by_user_id' => $manager->id,
        'updated_by_user_id' => $manager->id,
    ]);
    $this->actingAs($manager)->put("/staff/academics/sessions/{$secondSession->id}/current")
        ->assertSessionHasNoErrors();
    StudentEnrollment::query()->create([
        'student_record_id' => $student->id,
        'academic_session_id' => $secondSession->id,
        'school_grade_id' => $secondGrade->id,
        'current_marker' => 1,
        'created_by_user_id' => $manager->id,
    ]);
    AcademicOffering::query()->create([
        'academic_session_id' => $secondSession->id,
        'school_grade_id' => $secondGrade->id,
        'subject_id' => $subject->id,
        'created_by_user_id' => $manager->id,
    ]);

    $this->actingAs($studentUser)->get('/student')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('student/Dashboard')
            ->where('student.registration_number', 'KS/KJ/26/0004')
            ->where('academic_context.grade.status', 'verified')
            ->where('academic_context.grade.label', 'Approved Grade Two')
            ->where('academic_context.session.status', 'verified')
            ->where('academic_context.session.label', '2027/2028')
            ->where('academic_overview.subjects.status', 'available')
            ->where('academic_overview.subjects.count', 1)
            ->where('subjects.0.name', 'Verified Subject')
            ->missing('subjects.0.student_record_id'));

    expect(StudentEnrollment::query()->where('student_record_id', $student->id)->count())->toBe(2)
        ->and($student->fresh()->registration_number)->toBe('KS/KJ/26/0004');
});

it('isolates each student workspace and keeps missing academic data honest', function () {
    $manager = academicManager();
    ['session' => $session, 'grade' => $grade, 'subject' => $subject] = academicCatalogue($manager);
    $firstUser = User::factory()->create();
    $secondUser = User::factory()->create();
    $firstStudent = academicStudent(5, $firstUser);
    academicStudent(6, $secondUser);

    StudentEnrollment::query()->create([
        'student_record_id' => $firstStudent->id,
        'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id,
        'current_marker' => 1,
        'created_by_user_id' => $manager->id,
    ]);
    AcademicOffering::query()->create([
        'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id,
        'subject_id' => $subject->id,
        'created_by_user_id' => $manager->id,
    ]);

    $this->actingAs($secondUser)->get('/student')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('student.registration_number', 'KS/KJ/26/0006')
            ->where('academic_context.grade.status', 'not_assigned')
            ->where('academic_context.grade.label', null)
            ->where('academic_context.session.status', 'not_available')
            ->where('academic_overview.subjects.status', 'not_connected')
            ->where('subjects', []));
});
