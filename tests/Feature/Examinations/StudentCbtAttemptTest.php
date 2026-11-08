<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationAttemptAnswer;
use App\Models\ExaminationDraft;
use App\Models\ExaminationQuestion;
use App\Models\ExaminationQuestionFlag;
use App\Models\ExaminationQuestionProblemReport;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Services\ExaminationApprovalService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

function b6Student(array $context, int $sequence = 201): User
{
    $user = User::factory()->create(['email_verified_at' => now()]);
    $number = 'KS/KS/26/'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    $student = StudentRecord::query()->create(['student_reference' => $number, 'first_name' => 'CBT', 'last_name' => "Student {$sequence}", 'registration_number' => $number, 'admission_section' => 'senior', 'admission_year' => 2026, 'registration_sequence' => $sequence, 'parent_registered_phone' => '080'.str_pad((string) $sequence, 8, '0', STR_PAD_LEFT), 'name' => "CBT Student {$sequence}", 'email' => $user->email, 'verified_at' => now(), 'user_id' => $user->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $context['session']->id, 'school_grade_id' => $context['grade']->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now(), 'created_by_user_id' => $context['staff']->id]);

    return $user;
}

function b6Context(int $opensInMinutes = -5, int $closesInMinutes = 60): array
{
    $staff = User::factory()->create(['email_verified_at' => now(), 'can_approve_examinations' => true]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Exam', 'last_name' => 'Teacher', 'email' => $teacherUser->email, 'verified_by_user_id' => $staff->id, 'verified_at' => now(), 'activated_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $staff->id, 'updated_by_user_id' => $staff->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Senior Secondary Two', 'code' => 'SS2', 'sort_order' => 2, 'created_by_user_id' => $staff->id]);
    $subject = Subject::query()->create(['name' => 'Further Mathematics', 'code' => 'FMTH', 'created_by_user_id' => $staff->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $staff->id]);
    TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $staff->id]);
    $draft = ExaminationDraft::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'examination_type' => 'Term examination', 'title' => 'Further Mathematics Examination', 'duration_minutes' => 30, 'expected_objective_count' => 1, 'expected_theory_count' => 1, 'expected_total_marks' => 12, 'state' => ExaminationDraft::STATE_SUBMITTED, 'revision_number' => 4, 'submitted_at' => now()]);
    $objective = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'objective', 'sequence' => 1, 'number_label' => '1', 'prompt' => 'What is 4 + 4?', 'marks' => 2, 'correct_option_key' => 'B', 'source' => 'manual']);
    $objective->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => '6'], ['option_key' => 'B', 'sequence' => 2, 'content' => '8']]);
    ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'theory', 'sequence' => 2, 'number_label' => '2', 'prompt' => 'Show your working for a quadratic equation.', 'marks' => 10, 'correct_option_key' => null, 'source' => 'manual']);
    $context = compact('staff', 'teacherUser', 'teacher', 'session', 'grade', 'subject', 'offering', 'draft');
    $studentUser = b6Student($context);
    $approval = app(ExaminationApprovalService::class);
    $approval->decide($staff, $draft, 'approve', null);
    $schedule = $approval->schedule($staff, $draft, ['opens_at' => now('Africa/Lagos')->addMinutes($opensInMinutes)->format('Y-m-d\TH:i'), 'closes_at' => now('Africa/Lagos')->addMinutes($closesInMinutes)->format('Y-m-d\TH:i'), 'duration_minutes' => 30, 'instructions' => 'Read every question carefully.']);

    return $context + compact('studentUser', 'schedule');
}

it('lists only examinations backed by verified eligibility and denies early starts', function () {
    $context = b6Context(30, 90);
    $this->actingAs($context['studentUser'])->get('/student/examinations')->assertOk()->assertInertia(fn (Assert $page) => $page->component('student/examinations/Index')->has('groups.upcoming', 1)->has('groups.available', 0));
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start")->assertSessionHasErrors('examination');
    expect(ExaminationAttempt::query()->count())->toBe(0);
});

it('requires authentication and verified enrollment eligibility before starting', function () {
    $context = b6Context();
    $this->post("/student/examinations/{$context['schedule']->id}/start")->assertRedirect('/login');

    $outsider = User::factory()->create(['email_verified_at' => now()]);
    StudentRecord::query()->create([
        'student_reference' => 'KS/KS/26/0999',
        'first_name' => 'Outside',
        'last_name' => 'Enrollment',
        'registration_number' => 'KS/KS/26/0999',
        'admission_section' => 'senior',
        'admission_year' => 2026,
        'registration_sequence' => 999,
        'parent_registered_phone' => '08000000999',
        'name' => 'Outside Enrollment',
        'email' => $outsider->email,
        'verified_at' => now(),
        'user_id' => $outsider->id,
        'activated_at' => now(),
    ]);

    $this->actingAs($outsider)->post("/student/examinations/{$context['schedule']->id}/start")
        ->assertSessionHasErrors('examination');
    expect(ExaminationAttempt::query()->count())->toBe(0);
});

it('rejects an approved version that fails its server-side integrity check', function () {
    $context = b6Context();
    DB::table('examination_approved_versions')
        ->where('id', $context['schedule']->examination_approved_version_id)
        ->update(['content_hash' => str_repeat('0', 64)]);

    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start")
        ->assertSessionHasErrors('examination');
    expect(ExaminationAttempt::query()->count())->toBe(0);
});

it('creates one authorized attempt and uses the earlier duration or closing deadline', function () {
    $context = b6Context(-20, 20);
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start")->assertRedirect();
    $attempt = ExaminationAttempt::query()->firstOrFail();
    expect($attempt->deadline_at->equalTo($context['schedule']->closes_at))->toBeTrue();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start")->assertRedirect(route('student.examinations.attempts.show', $attempt));
    expect(ExaminationAttempt::query()->count())->toBe(1);
});

it('never exposes answer keys or marking data in student-facing attempt props', function () {
    $context = b6Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $this->actingAs($context['studentUser'])->get(route('student.examinations.attempts.show', $attempt))->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('student/examinations/Attempt')->where('questions.0.prompt', 'What is 4 + 4?')->where('questions.0.options.1.content', '8')
        ->missing('questions.0.correct_option_key')->missing('questions.0.marks')->missing('attempt.approved_version'));
});

it('isolates attempts between eligible students', function () {
    $context = b6Context();
    $other = b6Student($context, 202);
    app(ExaminationApprovalService::class)->refreshEligibility($context['schedule']);
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $first = ExaminationAttempt::query()->firstOrFail();
    $this->actingAs($other)->get(route('student.examinations.attempts.show', $first))->assertForbidden();
    $this->actingAs($other)->post("/student/examinations/{$context['schedule']->id}/start")->assertRedirect();
    expect(ExaminationAttempt::query()->count())->toBe(2)->and(ExaminationAttempt::query()->distinct()->count('student_record_id'))->toBe(2);
});

it('persists objective answers and rejects stale out-of-order saves', function () {
    $context = b6Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 2, 'objective_option_key' => 'B'])->assertOk()->assertJson(['acknowledged' => true, 'stale' => false, 'client_sequence' => 2]);
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 1, 'objective_option_key' => 'A'])->assertOk()->assertJson(['stale' => true, 'client_sequence' => 2]);
    expect(ExaminationAttemptAnswer::query()->firstOrFail()->objective_option_key)->toBe('B');
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 3, 'objective_option_key' => 'Z'])->assertUnprocessable();
});

it('persists typed theory and validated pointer stroke data across refresh', function () {
    $context = b6Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $strokes = [['points' => [['x' => .1, 'y' => .2, 'pressure' => .6, 'time' => 100], ['x' => .4, 'y' => .5, 'pressure' => .8, 'time' => 120]]]];
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/2", ['client_sequence' => 1, 'theory_text' => 'My typed working.', 'handwriting_strokes' => $strokes])->assertOk();
    $answer = ExaminationAttemptAnswer::query()->where('question_index', 2)->firstOrFail();
    expect($answer->theory_text)->toBe('My typed working.')->and($answer->handwriting_strokes)->toBe($strokes);
    $this->actingAs($context['studentUser'])->get(route('student.examinations.attempts.show', $attempt))->assertInertia(fn (Assert $page) => $page->where('answers.2.theory_text', 'My typed working.')->where('answers.2.handwriting_strokes.0.points.1.x', .4));
});

it('stores review bookmarks and question problem reports separately', function () {
    $context = b6Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/review/1", ['marked' => true])->assertOk();
    $this->actingAs($context['studentUser'])->postJson("/student/examinations/attempts/{$attempt->id}/reports/1", ['category' => 'incorrect_options', 'explanation' => 'Two options appear equivalent.'])->assertOk();
    expect(ExaminationQuestionFlag::query()->firstOrFail()->marked_for_review)->toBeTrue()
        ->and(ExaminationQuestionProblemReport::query()->firstOrFail()->category)->toBe('incorrect_options');
});

it('submits idempotently freezes answers and returns a server receipt', function () {
    $context = b6Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 1, 'objective_option_key' => 'A'])->assertOk();
    $this->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect(route('student.examinations.attempts.show', $attempt));
    $receipt = $attempt->fresh()->receipt_code;
    expect($receipt)->not->toBeNull()->and($attempt->fresh()->submission_reason)->toBe('manual');
    $this->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();
    expect($attempt->fresh()->receipt_code)->toBe($receipt);
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 2, 'objective_option_key' => 'B'])->assertForbidden();
    $this->actingAs($context['studentUser'])->get(route('student.examinations.attempts.show', $attempt))->assertInertia(fn (Assert $page) => $page->component('student/examinations/Receipt')->where('attempt.receipt_code', $receipt));
});

it('auto-finalizes last server-saved answers at the immutable deadline', function () {
    $context = b6Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $this->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 1, 'objective_option_key' => 'B'])->assertOk();
    $this->travelTo($attempt->deadline_at);
    Artisan::call('examinations:finalize-expired');
    expect($attempt->fresh()->status)->toBe(ExaminationAttempt::STATUS_SUBMITTED)
        ->and($attempt->fresh()->submission_reason)->toBe('deadline')
        ->and(ExaminationAttemptAnswer::query()->firstOrFail()->objective_option_key)->toBe('B');
});
