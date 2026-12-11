<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationAttemptAnswer;
use App\Models\ExaminationAttemptEvent;
use App\Models\ExaminationDraft;
use App\Models\ExaminationQuestion;
use App\Models\ExaminationTheoryMark;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Services\ExaminationApprovalService;
use Inertia\Testing\AssertableInertia as Assert;
use LogicException;

/** @return array<string,mixed> */
function b8Context(): array
{
    $staff = User::factory()->create(['email_verified_at' => now(), 'can_approve_examinations' => true]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Theory', 'last_name' => 'Teacher', 'email' => $teacherUser->email, 'verified_by_user_id' => $staff->id, 'verified_at' => now(), 'activated_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $staff->id, 'updated_by_user_id' => $staff->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Senior Secondary One', 'code' => 'SS1', 'sort_order' => 1, 'created_by_user_id' => $staff->id]);
    $subject = Subject::query()->create(['name' => 'English Language', 'code' => 'ENG', 'created_by_user_id' => $staff->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $staff->id]);
    TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $staff->id]);
    $draft = ExaminationDraft::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'examination_type' => 'Midterm', 'title' => 'English Theory Marking', 'duration_minutes' => 30, 'expected_objective_count' => 1, 'expected_theory_count' => 1, 'expected_total_marks' => 6, 'state' => ExaminationDraft::STATE_SUBMITTED, 'revision_number' => 1, 'submitted_at' => now()]);
    $objective = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'objective', 'sequence' => 1, 'number_label' => '1', 'prompt' => 'Choose the correct answer.', 'marks' => 1, 'correct_option_key' => 'A', 'source' => 'manual']);
    $objective->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => 'Correct'], ['option_key' => 'B', 'sequence' => 2, 'content' => 'Incorrect']]);
    ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'theory', 'sequence' => 2, 'number_label' => '2', 'prompt' => 'Explain your answer.', 'marks' => 5, 'correct_option_key' => null, 'source' => 'manual']);
    $studentUser = User::factory()->create(['email_verified_at' => now()]);
    $student = StudentRecord::query()->create(['student_reference' => 'KS/KS/26/0801', 'first_name' => 'Ada', 'last_name' => 'Student', 'registration_number' => 'KS/KS/26/0801', 'admission_section' => 'senior', 'admission_year' => 2026, 'registration_sequence' => 801, 'parent_registered_phone' => '08000000801', 'name' => 'Ada Student', 'email' => $studentUser->email, 'verified_at' => now(), 'user_id' => $studentUser->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now(), 'created_by_user_id' => $staff->id]);
    $approval = app(ExaminationApprovalService::class);
    $approval->decide($staff, $draft, 'approve', null);
    $schedule = $approval->schedule($staff, $draft, ['opens_at' => now('Africa/Lagos')->subMinutes(5)->format('Y-m-d\TH:i'), 'closes_at' => now('Africa/Lagos')->addMinutes(60)->format('Y-m-d\TH:i'), 'duration_minutes' => 30]);

    return compact('staff', 'teacherUser', 'teacher', 'draft', 'studentUser', 'student', 'schedule');
}

function b8Submitted(array $context): ExaminationAttempt
{
    test()->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start")->assertRedirect();
    $attempt = ExaminationAttempt::query()->firstOrFail();
    test()->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/2", ['client_sequence' => 1, 'theory_text' => 'A reasoned student response.', 'handwriting_strokes' => [['points' => [['x' => 0.1, 'y' => 0.2, 'pressure' => 0.7, 'time' => 1], ['x' => 0.2, 'y' => 0.3, 'pressure' => 0.7, 'time' => 2]]]]])->assertOk();
    test()->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();

    return $attempt->fresh(['approvedVersion']);
}

it('keeps original theory answers immutable and supports draft, fractional marks and finalization', function () {
    $context = b8Context();
    $attempt = b8Submitted($context);
    $endpoint = "/teacher/examinations/scripts/{$attempt->id}/theory/2";

    $this->actingAs($context['teacherUser'])->get(route('teacher.examinations.scripts.show', $attempt))->assertInertia(fn (Assert $page) => $page->where('script.questions.1.theory_mark.status', 'unmarked')->where('script.questions.1.theory_text', 'A reasoned student response.'));
    $this->actingAs($context['teacherUser'])->putJson($endpoint, ['awarded_marks' => 3.25, 'comments' => 'Clear reasoning.', 'annotations' => [['id' => 'a1', 'type' => 'tick', 'x' => 20, 'y' => 20]]])->assertOk()->assertJsonPath('mark.status', ExaminationTheoryMark::STATUS_DRAFT);
    expect(ExaminationTheoryMark::query()->firstOrFail()->awarded_marks)->toBe('3.25');
    $this->actingAs($context['teacherUser'])->putJson($endpoint, ['awarded_marks' => 6])->assertUnprocessable();
    $this->actingAs($context['teacherUser'])->postJson($endpoint.'/finalize')->assertOk()->assertJsonPath('finalized', true);
    expect(ExaminationTheoryMark::query()->firstOrFail()->status)->toBe(ExaminationTheoryMark::STATUS_AWAITING_ADMIN);
    expect(ExaminationAttemptEvent::query()->where('event_type', 'theory_mark_teacher_finalized')->exists())->toBeTrue();
    $this->actingAs($context['teacherUser'])->postJson($endpoint.'/finalize')->assertUnprocessable();
    expect(fn () => ExaminationAttemptAnswer::query()->where('examination_attempt_id', $attempt->id)->where('question_index', 2)->firstOrFail()->update(['theory_text' => 'tampered']))->toThrow(LogicException::class);
});

it('denies unrelated teachers and students from theory marking and keeps scores private', function () {
    $context = b8Context();
    $attempt = b8Submitted($context);
    $endpoint = "/teacher/examinations/scripts/{$attempt->id}/theory/2";
    $other = User::factory()->create(['email_verified_at' => now()]);
    TeacherRecord::query()->create(['user_id' => $other->id, 'first_name' => 'Other', 'last_name' => 'Teacher', 'email' => $other->email, 'verified_by_user_id' => $context['staff']->id, 'verified_at' => now(), 'activated_at' => now()]);
    $this->actingAs($other)->putJson($endpoint, ['awarded_marks' => 1])->assertForbidden();
    $this->actingAs($context['studentUser'])->putJson($endpoint, ['awarded_marks' => 1])->assertForbidden();
    $this->actingAs($context['studentUser'])->get(route('student.examinations.attempts.show', $attempt))->assertInertia(fn (Assert $page) => $page->missing('attempt.objective_total')->missing('attempt.theory_marks'));
});
