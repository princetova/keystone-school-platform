<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationAttemptAnswer;
use App\Models\ExaminationAttemptEvent;
use App\Models\ExaminationDraft;
use App\Models\ExaminationMarkingRun;
use App\Models\ExaminationObjectiveMark;
use App\Models\ExaminationQuestion;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Services\ExaminationApprovalService;
use App\Services\ExaminationObjectiveMarkingService;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array<string,mixed> */
function b7Context(): array
{
    $staff = User::factory()->create(['email_verified_at' => now(), 'can_approve_examinations' => true]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Marking', 'last_name' => 'Teacher', 'email' => $teacherUser->email, 'verified_by_user_id' => $staff->id, 'verified_at' => now(), 'activated_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $staff->id, 'updated_by_user_id' => $staff->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Senior Secondary One', 'code' => 'SS1', 'sort_order' => 1, 'created_by_user_id' => $staff->id]);
    $subject = Subject::query()->create(['name' => 'Mathematics', 'code' => 'MTH', 'created_by_user_id' => $staff->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $staff->id]);
    TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $staff->id]);
    $draft = ExaminationDraft::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'examination_type' => 'Midterm', 'title' => 'Mathematics Marking Test', 'duration_minutes' => 30, 'expected_objective_count' => 2, 'expected_theory_count' => 1, 'expected_total_marks' => 7, 'state' => ExaminationDraft::STATE_SUBMITTED, 'revision_number' => 1, 'submitted_at' => now()]);
    $first = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'objective', 'sequence' => 1, 'number_label' => '1', 'prompt' => 'What is 2 + 2?', 'marks' => 1.25, 'correct_option_key' => 'B', 'source' => 'manual']);
    $first->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => '3'], ['option_key' => 'B', 'sequence' => 2, 'content' => '4']]);
    $second = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'objective', 'sequence' => 2, 'number_label' => '2', 'prompt' => 'What is 3 + 3?', 'marks' => .75, 'correct_option_key' => 'A', 'source' => 'manual']);
    $second->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => '6'], ['option_key' => 'B', 'sequence' => 2, 'content' => '7']]);
    ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'theory', 'sequence' => 3, 'number_label' => '3', 'prompt' => 'Show your working.', 'marks' => 5, 'correct_option_key' => null, 'source' => 'manual']);
    $studentUser = User::factory()->create(['email_verified_at' => now()]);
    $student = StudentRecord::query()->create(['student_reference' => 'KS/KS/26/0701', 'first_name' => 'Ada', 'last_name' => 'Student', 'registration_number' => 'KS/KS/26/0701', 'admission_section' => 'senior', 'admission_year' => 2026, 'registration_sequence' => 701, 'parent_registered_phone' => '08000000701', 'name' => 'Ada Student', 'email' => $studentUser->email, 'verified_at' => now(), 'user_id' => $studentUser->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now(), 'created_by_user_id' => $staff->id]);
    $approval = app(ExaminationApprovalService::class);
    $approval->decide($staff, $draft, 'approve', null);
    $schedule = $approval->schedule($staff, $draft, ['opens_at' => now('Africa/Lagos')->subMinutes(5)->format('Y-m-d\\TH:i'), 'closes_at' => now('Africa/Lagos')->addMinutes(60)->format('Y-m-d\\TH:i'), 'duration_minutes' => 30]);

    return compact('staff', 'teacherUser', 'teacher', 'session', 'grade', 'subject', 'offering', 'draft', 'studentUser', 'student', 'schedule');
}

function b7Start(array $context): ExaminationAttempt
{
    test()->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start")->assertRedirect();

    return ExaminationAttempt::query()->firstOrFail();
}

it('automatically marks objective answers with fractional allocations and zero unanswered marks', function () {
    $context = b7Context();
    $attempt = b7Start($context);
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 1, 'objective_option_key' => 'B'])->assertOk();
    $this->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();

    $run = ExaminationMarkingRun::query()->with('objectiveMarks')->firstOrFail();
    expect($run->status)->toBe(ExaminationMarkingRun::STATUS_COMPLETED)
        ->and($run->objective_total)->toBe('1.25')
        ->and($run->objective_question_count)->toBe(2)
        ->and($run->marked_question_count)->toBe(1)
        ->and($run->objectiveMarks->where('question_index', 1)->first()->outcome)->toBe('correct')
        ->and($run->objectiveMarks->where('question_index', 2)->first()->outcome)->toBe('unanswered')
        ->and($run->objectiveMarks->where('question_index', 2)->first()->awarded_marks)->toBe('0.00');
});

it('pins marking to the approved version and does not process a completed run twice', function () {
    $context = b7Context();
    $attempt = b7Start($context);
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 1, 'objective_option_key' => 'A'])->assertOk();
    $this->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();
    $run = ExaminationMarkingRun::query()->firstOrFail();
    $draftQuestion = ExaminationQuestion::query()->where('examination_draft_id', $context['draft']->id)->where('sequence', 1)->firstOrFail();
    $draftQuestion->update(['correct_option_key' => 'A']);
    $again = app(ExaminationObjectiveMarkingService::class)->mark($attempt->fresh());

    expect($again->id)->toBe($run->id)
        ->and($again->objective_total)->toBe('0.00')
        ->and($again->examination_approved_version_id)->toBe($context['schedule']->examination_approved_version_id)
        ->and(ExaminationObjectiveMark::query()->where('examination_marking_run_id', $run->id)->count())->toBe(2);
});

it('records a failed marking exception without releasing a score when the approved version is invalid', function () {
    $context = b7Context();
    $attempt = b7Start($context);
    DB::table('examination_approved_versions')->where('id', $attempt->examination_approved_version_id)->update(['content_hash' => str_repeat('0', 64)]);
    $this->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();

    expect($attempt->fresh()->status)->toBe(ExaminationAttempt::STATUS_SUBMITTED)
        ->and($attempt->fresh()->markingRun->status)->toBe(ExaminationMarkingRun::STATUS_FAILED)
        ->and($attempt->fresh()->markingRun->objective_total)->toBeNull()
        ->and(ExaminationAttemptEvent::query()->where('event_type', 'objective_marking_failed')->exists())->toBeTrue();
    $this->actingAs($context['studentUser'])->get(route('student.examinations.attempts.show', $attempt))->assertInertia(fn (Assert $page) => $page->component('student/examinations/Receipt')->missing('attempt.objective_total'));
});

it('provides assigned teachers their submitted scripts and denies unrelated teachers and students', function () {
    $context = b7Context();
    $attempt = b7Start($context);
    $this->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();
    $this->actingAs($context['teacherUser'])->get('/teacher/examinations/scripts')->assertOk()->assertInertia(fn (Assert $page) => $page->component('teacher/examinations/Scripts')->where('scripts.0.id', $attempt->id)->where('scripts.0.marking_status', 'completed'));
    $this->actingAs($context['teacherUser'])->get(route('teacher.examinations.scripts.show', $attempt))->assertOk()->assertInertia(fn (Assert $page) => $page->component('teacher/examinations/Script')->where('script.questions.0.objective_option_key', null)->where('script.marking.status', 'completed'));
    $otherTeacher = User::factory()->create(['email_verified_at' => now()]);
    TeacherRecord::query()->create(['user_id' => $otherTeacher->id, 'first_name' => 'Other', 'last_name' => 'Teacher', 'email' => $otherTeacher->email, 'verified_by_user_id' => $context['staff']->id, 'verified_at' => now(), 'activated_at' => now()]);
    $this->actingAs($otherTeacher)->get(route('teacher.examinations.scripts.show', $attempt))->assertForbidden();
    $this->actingAs($context['studentUser'])->get(route('teacher.examinations.scripts.show', $attempt))->assertForbidden();
});

it('keeps submitted answer records immutable after finalization', function () {
    $context = b7Context();
    $attempt = b7Start($context);
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 1, 'objective_option_key' => 'B'])->assertOk();
    $this->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();

    expect(fn () => ExaminationAttemptAnswer::query()->firstOrFail()->update(['objective_option_key' => 'A']))->toThrow(LogicException::class);
});
