<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\Assignment;
use App\Models\AssignmentEligibility;
use App\Models\AssignmentEvent;
use App\Models\AssignmentSubmission;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array<string, mixed> */
function d2Context(): array
{
    $manager = User::factory()->create(['email_verified_at' => now(), 'can_manage_teaching_assignments' => true]);
    $teacherUser = User::factory()->create(['email' => 'assignments.teacher@example.test', 'email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create([
        'user_id' => $teacherUser->id, 'first_name' => 'Amara', 'last_name' => 'Okoye',
        'email' => $teacherUser->email, 'verified_by_user_id' => $manager->id,
        'verified_at' => now(), 'activated_at' => now(),
    ]);
    $session = AcademicSession::query()->create([
        'name' => '2026/2027', 'current_marker' => 1,
        'created_by_user_id' => $manager->id, 'updated_by_user_id' => $manager->id,
    ]);
    $grade = SchoolGrade::query()->create([
        'name' => 'Junior Secondary One', 'code' => 'JSS1', 'sort_order' => 1,
        'created_by_user_id' => $manager->id,
    ]);
    $otherGrade = SchoolGrade::query()->create([
        'name' => 'Junior Secondary Two', 'code' => 'JSS2', 'sort_order' => 2,
        'created_by_user_id' => $manager->id,
    ]);
    $subject = Subject::query()->create([
        'name' => 'English Language', 'code' => 'ENG', 'is_active' => true,
        'created_by_user_id' => $manager->id,
    ]);
    $offering = AcademicOffering::query()->create([
        'academic_session_id' => $session->id, 'school_grade_id' => $grade->id,
        'subject_id' => $subject->id, 'created_by_user_id' => $manager->id,
    ]);
    $scope = TeachingAssignment::query()->create([
        'teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id,
        'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1,
        'assigned_at' => now(), 'created_by_user_id' => $manager->id,
    ]);
    [$studentUser, $student] = d2Student($manager, $session, $grade, 1);
    [$otherUser, $otherStudent] = d2Student($manager, $session, $otherGrade, 2);

    return compact('manager', 'teacherUser', 'teacher', 'session', 'grade', 'otherGrade', 'subject', 'offering', 'scope', 'studentUser', 'student', 'otherUser', 'otherStudent');
}

/** @return array{0: User, 1: StudentRecord} */
function d2Student(User $manager, AcademicSession $session, SchoolGrade $grade, int $sequence): array
{
    $user = User::factory()->create(['email' => "learner{$sequence}@example.test", 'email_verified_at' => now()]);
    $student = StudentRecord::query()->create([
        'student_reference' => "KS/KJ/26/000{$sequence}",
        'registration_number' => "KS/KJ/26/000{$sequence}",
        'admission_section' => 'junior', 'admission_year' => 2026,
        'registration_sequence' => $sequence, 'parent_registered_phone' => '08012345678',
        'first_name' => 'Learner', 'last_name' => "Number {$sequence}",
        'name' => "Learner Number {$sequence}", 'email' => $user->email,
        'verified_at' => now(), 'verified_by_user_id' => $manager->id,
        'user_id' => $user->id, 'activated_at' => now(),
    ]);
    StudentEnrollment::query()->create([
        'student_record_id' => $student->id, 'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED,
        'current_marker' => 1, 'effective_on' => now()->toDateString(),
        'created_by_user_id' => $manager->id,
    ]);

    return [$user, $student];
}

/** @param array<string, mixed> $context */
function d2CreateAssignment(array $context, array $overrides = []): Assignment
{
    return Assignment::query()->create(array_merge([
        'teaching_assignment_id' => $context['scope']->id,
        'academic_offering_id' => $context['offering']->id,
        'teacher_record_id' => $context['teacher']->id,
        'term' => 'First Term', 'title' => 'Reading and response',
        'instructions' => 'Read the supplied passage and explain the central idea in your own words.',
        'maximum_marks' => 20, 'due_at' => now()->addDays(2),
        'state' => Assignment::STATE_DRAFT,
        'created_by_user_id' => $context['teacherUser']->id,
        'updated_by_user_id' => $context['teacherUser']->id,
    ], $overrides));
}

it('limits assignment authoring to the teachers exact active academic scope', function () {
    $context = d2Context();

    $this->get('/teacher/assignments')->assertRedirect('/login');
    $this->actingAs($context['teacherUser'])->get('/teacher/assignments')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('teacher/assignments/Index')->has('scopes', 1));

    $this->actingAs($context['teacherUser'])->post('/teacher/assignments', [
        'teaching_assignment_id' => $context['scope']->id,
        'term' => 'First Term', 'title' => 'Reading and response',
        'instructions' => 'Read the supplied passage and explain the central idea in your own words.',
        'maximum_marks' => 20, 'due_at' => now()->addDays(2)->timezone('Africa/Lagos')->format('Y-m-d\TH:i'),
    ])->assertSessionHasNoErrors();

    expect(Assignment::query()->firstOrFail()->state)->toBe(Assignment::STATE_DRAFT);

    $otherUser = User::factory()->create(['email_verified_at' => now()]);
    $otherTeacher = TeacherRecord::query()->create([
        'user_id' => $otherUser->id, 'first_name' => 'Other', 'last_name' => 'Teacher',
        'email' => $otherUser->email, 'verified_by_user_id' => $context['manager']->id,
        'verified_at' => now(), 'activated_at' => now(),
    ]);
    expect($otherTeacher)->not->toBeNull();
    $this->actingAs($otherUser)->post('/teacher/assignments', [
        'teaching_assignment_id' => $context['scope']->id,
        'term' => 'First Term', 'title' => 'Unauthorized assignment',
        'instructions' => 'This teacher does not own the selected teaching assignment.',
        'maximum_marks' => 10, 'due_at' => now()->addDay()->format('Y-m-d\TH:i'),
    ])->assertSessionHasErrors('teaching_assignment_id');
});

it('publishes once and snapshots only students in the matching verified enrollment', function () {
    Storage::fake('local');
    $context = d2Context();
    $assignment = d2CreateAssignment($context);

    $this->actingAs($context['teacherUser'])->post("/teacher/assignments/{$assignment->id}/materials", [
        'material' => UploadedFile::fake()->create('reading-guide.pdf', 90, 'application/pdf'),
    ])->assertSessionHasNoErrors();

    $this->actingAs($context['teacherUser'])->post("/teacher/assignments/{$assignment->id}/publish")
        ->assertSessionHasNoErrors();

    expect($assignment->fresh()->state)->toBe(Assignment::STATE_PUBLISHED)
        ->and(AssignmentEligibility::query()->where('assignment_id', $assignment->id)->count())->toBe(1)
        ->and(AssignmentEligibility::query()->where('student_record_id', $context['student']->id)->exists())->toBeTrue()
        ->and(AssignmentEligibility::query()->where('student_record_id', $context['otherStudent']->id)->exists())->toBeFalse();

    $this->actingAs($context['studentUser'])->get('/student/assignments')
        ->assertInertia(fn (Assert $page) => $page->component('student/Assignments')->has('assignments', 1));
    $material = $assignment->materials()->firstOrFail();
    $this->actingAs($context['studentUser'])->get("/student/assignments/{$assignment->id}/materials/{$material->id}/download")
        ->assertOk();
    $this->actingAs($context['otherUser'])->get("/student/assignments/{$assignment->id}/materials/{$material->id}/download")
        ->assertForbidden();
    $this->actingAs($context['otherUser'])->get("/student/assignments/{$assignment->id}")->assertForbidden();
    $this->actingAs($context['teacherUser'])->post("/teacher/assignments/{$assignment->id}/publish")
        ->assertSessionHasErrors('assignment');
});

it('saves private work uploads safely and locks a server confirmed submission', function () {
    Storage::fake('local');
    $context = d2Context();
    $assignment = d2CreateAssignment($context, ['state' => Assignment::STATE_PUBLISHED, 'published_at' => now()]);
    $eligibility = AssignmentEligibility::query()->create([
        'assignment_id' => $assignment->id, 'student_record_id' => $context['student']->id,
        'student_enrollment_id' => $context['student']->enrollments()->firstOrFail()->id, 'created_at' => now(),
    ]);

    $this->actingAs($context['studentUser'])->put("/student/assignments/{$assignment->id}/draft", [
        'typed_response' => 'The passage explains why careful reading supports independent thought.',
    ])->assertSessionHasNoErrors();
    $this->actingAs($context['studentUser'])->post("/student/assignments/{$assignment->id}/attachments", [
        'attachment' => UploadedFile::fake()->create('response.pdf', 120, 'application/pdf'),
    ])->assertSessionHasNoErrors();

    $submission = AssignmentSubmission::query()->where('assignment_eligibility_id', $eligibility->id)->firstOrFail();
    expect($submission->typed_response)->toContain('independent thought')
        ->and($submission->attachments()->count())->toBe(1);
    Storage::disk('local')->assertExists($submission->attachments()->firstOrFail()->stored_path);
    $attachment = $submission->attachments()->firstOrFail();
    $this->actingAs($context['studentUser'])->get("/student/assignments/{$assignment->id}/attachments/{$attachment->id}/download")
        ->assertOk();
    $this->actingAs($context['otherUser'])->get("/student/assignments/{$assignment->id}/attachments/{$attachment->id}/download")
        ->assertNotFound();

    $this->actingAs($context['studentUser'])->post("/student/assignments/{$assignment->id}/submit")
        ->assertSessionHasNoErrors();
    expect($submission->fresh()->status)->toBe(AssignmentSubmission::STATUS_SUBMITTED)
        ->and($submission->fresh()->submitted_at)->not->toBeNull();

    $this->actingAs($context['studentUser'])->put("/student/assignments/{$assignment->id}/draft", ['typed_response' => 'Replacement'])
        ->assertSessionHasErrors('submission');
    $this->actingAs($context['studentUser'])->post("/student/assignments/{$assignment->id}/submit")
        ->assertSessionHasErrors('submission');
});

it('rejects late work invalid files and cross student attachment access', function () {
    Storage::fake('local');
    $context = d2Context();
    $assignment = d2CreateAssignment($context, ['state' => Assignment::STATE_PUBLISHED, 'published_at' => now(), 'due_at' => now()->subMinute()]);
    AssignmentEligibility::query()->create([
        'assignment_id' => $assignment->id, 'student_record_id' => $context['student']->id,
        'student_enrollment_id' => $context['student']->enrollments()->firstOrFail()->id, 'created_at' => now(),
    ]);
    $this->actingAs($context['studentUser'])->put("/student/assignments/{$assignment->id}/draft", ['typed_response' => 'Late'])
        ->assertSessionHasErrors('assignment');

    $open = d2CreateAssignment($context, ['state' => Assignment::STATE_PUBLISHED, 'published_at' => now()]);
    AssignmentEligibility::query()->create([
        'assignment_id' => $open->id, 'student_record_id' => $context['student']->id,
        'student_enrollment_id' => $context['student']->enrollments()->firstOrFail()->id, 'created_at' => now(),
    ]);
    $this->actingAs($context['studentUser'])->post("/student/assignments/{$open->id}/attachments", [
        'attachment' => UploadedFile::fake()->create('script.exe', 1, 'application/x-msdownload'),
    ])->assertSessionHasErrors('attachment');
});

it('keeps draft marking private enforces the maximum and releases one locked review', function () {
    $context = d2Context();
    $assignment = d2CreateAssignment($context, ['state' => Assignment::STATE_PUBLISHED, 'published_at' => now()]);
    $eligibility = AssignmentEligibility::query()->create([
        'assignment_id' => $assignment->id, 'student_record_id' => $context['student']->id,
        'student_enrollment_id' => $context['student']->enrollments()->firstOrFail()->id, 'created_at' => now(),
    ]);
    $submission = AssignmentSubmission::query()->create([
        'assignment_id' => $assignment->id, 'assignment_eligibility_id' => $eligibility->id,
        'student_record_id' => $context['student']->id, 'academic_session_id' => $context['session']->id,
        'typed_response' => 'A complete response.', 'status' => AssignmentSubmission::STATUS_SUBMITTED,
        'submitted_at' => now(),
    ]);

    $this->actingAs($context['teacherUser'])->put("/teacher/assignments/{$assignment->id}/submissions/{$submission->id}/review", [
        'feedback' => 'Clear reasoning.', 'awarded_marks' => 25,
    ])->assertSessionHasErrors('awarded_marks');
    $this->actingAs($context['teacherUser'])->put("/teacher/assignments/{$assignment->id}/submissions/{$submission->id}/review", [
        'feedback' => 'Clear reasoning with a strong explanation.', 'awarded_marks' => 18,
    ])->assertSessionHasNoErrors();

    $this->actingAs($context['studentUser'])->get("/student/assignments/{$assignment->id}")
        ->assertInertia(fn (Assert $page) => $page->where('submission.feedback', null)->where('submission.awarded_marks', null));

    $this->actingAs($context['teacherUser'])->post("/teacher/assignments/{$assignment->id}/submissions/{$submission->id}/release")
        ->assertSessionHasNoErrors();
    $this->actingAs($context['studentUser'])->get("/student/assignments/{$assignment->id}")
        ->assertInertia(fn (Assert $page) => $page->where('submission.feedback', 'Clear reasoning with a strong explanation.')->where('submission.awarded_marks', 18));
    $this->actingAs($context['teacherUser'])->put("/teacher/assignments/{$assignment->id}/submissions/{$submission->id}/review", [
        'feedback' => 'Changed after release', 'awarded_marks' => 17,
    ])->assertSessionHasErrors('review');
});

it('rejects cross teacher review and keeps audit events immutable', function () {
    $context = d2Context();
    $assignment = d2CreateAssignment($context, ['state' => Assignment::STATE_PUBLISHED, 'published_at' => now()]);
    $eligibility = AssignmentEligibility::query()->create([
        'assignment_id' => $assignment->id, 'student_record_id' => $context['student']->id,
        'student_enrollment_id' => $context['student']->enrollments()->firstOrFail()->id, 'created_at' => now(),
    ]);
    $submission = AssignmentSubmission::query()->create([
        'assignment_id' => $assignment->id, 'assignment_eligibility_id' => $eligibility->id,
        'student_record_id' => $context['student']->id, 'academic_session_id' => $context['session']->id,
        'typed_response' => 'Submitted response.', 'status' => AssignmentSubmission::STATUS_SUBMITTED, 'submitted_at' => now(),
    ]);
    $outsider = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($outsider)->put("/teacher/assignments/{$assignment->id}/submissions/{$submission->id}/review", [
        'feedback' => 'Unauthorized', 'awarded_marks' => 10,
    ])->assertForbidden();

    $event = AssignmentEvent::query()->create([
        'assignment_id' => $assignment->id, 'assignment_submission_id' => $submission->id,
        'student_record_id' => $context['student']->id, 'actor_user_id' => $context['teacherUser']->id,
        'event_type' => 'test_event', 'context' => [], 'created_at' => now(),
    ]);
    expect(fn () => $event->update(['event_type' => 'rewritten']))->toThrow(LogicException::class)
        ->and(fn () => $event->delete())->toThrow(LogicException::class);
});
