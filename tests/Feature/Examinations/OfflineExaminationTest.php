<?php

use App\Models\ExaminationAnswerSyncOperation;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationAttemptAnswer;
use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\ExaminationDraft;
use App\Models\ExaminationQuestion;
use App\Models\ExaminationSchedule;
use App\Models\ExaminationSubmissionIntent;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Services\ExaminationApprovalService;
use Illuminate\Support\Str;

function b11Context(): array
{
    $staff = User::factory()->create(['email_verified_at' => now(), 'can_approve_examinations' => true]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Offline', 'last_name' => 'Teacher', 'email' => $teacherUser->email, 'verified_by_user_id' => $staff->id, 'verified_at' => now(), 'activated_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $staff->id, 'updated_by_user_id' => $staff->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Senior Secondary One', 'code' => 'SS1', 'sort_order' => 1, 'created_by_user_id' => $staff->id]);
    $subject = Subject::query()->create(['name' => 'Offline Mathematics', 'code' => 'OMTH', 'created_by_user_id' => $staff->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $staff->id]);
    TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $staff->id]);
    $draft = ExaminationDraft::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'examination_type' => 'Mock', 'title' => 'Offline Mock', 'duration_minutes' => 30, 'expected_objective_count' => 1, 'expected_theory_count' => 0, 'expected_total_marks' => 2, 'state' => ExaminationDraft::STATE_SUBMITTED, 'revision_number' => 1, 'submitted_at' => now()]);
    $question = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'objective', 'sequence' => 1, 'number_label' => '1', 'prompt' => 'Choose the correct answer.', 'marks' => 2, 'correct_option_key' => 'B', 'source' => 'manual']);
    $question->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => 'First'], ['option_key' => 'B', 'sequence' => 2, 'content' => 'Second']]);
    $studentUser = User::factory()->create(['email_verified_at' => now()]);
    $student = StudentRecord::query()->create(['student_reference' => 'KS/KS/26/8111', 'first_name' => 'Offline', 'last_name' => 'Student', 'registration_number' => 'KS/KS/26/8111', 'admission_section' => 'senior', 'admission_year' => 2026, 'registration_sequence' => 8111, 'parent_registered_phone' => '08018111111', 'name' => 'Offline Student', 'email' => $studentUser->email, 'verified_at' => now(), 'user_id' => $studentUser->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now(), 'created_by_user_id' => $staff->id]);
    $approval = app(ExaminationApprovalService::class);
    $approval->decide($staff, $draft, 'approve', null);
    $schedule = $approval->schedule($staff, $draft, ['opens_at' => now('Africa/Lagos')->subMinutes(5)->format('Y-m-d\\TH:i'), 'closes_at' => now('Africa/Lagos')->addHour()->format('Y-m-d\\TH:i'), 'duration_minutes' => 30]);
    return compact('studentUser', 'schedule');
}

it('prepares only the authorized question package without answer keys', function () {
    $context = b11Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $response = $this->actingAs($context['studentUser'])->postJson("/student/examinations/attempts/{$attempt->id}/offline/prepare");
    $response->assertOk()->assertJsonPath('offline_package.attempt_id', $attempt->id)->assertJsonMissingPath('offline_package.questions.0.correct_option_key');
});

it('synchronizes idempotently, preserves sequence ordering and confirms offline submission only with a server receipt', function () {
    $context = b11Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $operationId = (string) Str::uuid();
    $payload = ['operations' => [['operation_id' => $operationId, 'approved_version_id' => $attempt->examination_approved_version_id, 'question_index' => 1, 'client_sequence' => 1, 'objective_option_key' => 'B']], 'submission_intent' => null];
    $first = $this->actingAs($context['studentUser'])->postJson("/student/examinations/attempts/{$attempt->id}/offline/synchronize", $payload);
    $first->assertOk()->assertJsonPath('operations.0.state', ExaminationAnswerSyncOperation::STATE_ACKNOWLEDGED);
    $this->actingAs($context['studentUser'])->postJson("/student/examinations/attempts/{$attempt->id}/offline/synchronize", $payload)->assertJsonPath('operations.0.state', ExaminationAnswerSyncOperation::STATE_ACKNOWLEDGED);
    expect(ExaminationAnswerSyncOperation::query()->where('operation_id', $operationId)->count())->toBe(1);

    $intentId = (string) Str::uuid();
    $submission = $this->actingAs($context['studentUser'])->postJson("/student/examinations/attempts/{$attempt->id}/offline/synchronize", ['operations' => [], 'submission_intent' => ['intent_id' => $intentId]]);
    $submission->assertOk()->assertJsonPath('submission.state', 'confirmed')->assertJsonPath('submission.receipt_code', fn ($value): bool => is_string($value) && $value !== '');
    expect($attempt->fresh()->status)->toBe(ExaminationAttempt::STATUS_SUBMITTED)->and(ExaminationSubmissionIntent::query()->firstOrFail()->state)->toBe('accepted');
});

it('rejects offline synchronization for another student and keeps submitted attempts immutable', function () {
    $context = b11Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $other = User::factory()->create(['email_verified_at' => now()]);
    $this->actingAs($other)->postJson("/student/examinations/attempts/{$attempt->id}/offline/synchronize", ['operations' => []])->assertForbidden();
    $this->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true]);
    $this->actingAs($context['studentUser'])->postJson("/student/examinations/attempts/{$attempt->id}/offline/synchronize", ['operations' => []])->assertForbidden();
});

it('keeps the highest server-accepted client sequence when operations arrive out of order', function () {
    $context = b11Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $newer = ['operation_id' => (string) Str::uuid(), 'approved_version_id' => $attempt->examination_approved_version_id, 'question_index' => 1, 'client_sequence' => 2, 'objective_option_key' => 'B'];
    $older = ['operation_id' => (string) Str::uuid(), 'approved_version_id' => $attempt->examination_approved_version_id, 'question_index' => 1, 'client_sequence' => 1, 'objective_option_key' => 'A'];

    $response = $this->actingAs($context['studentUser'])->postJson("/student/examinations/attempts/{$attempt->id}/offline/synchronize", ['operations' => [$newer, $older]]);

    $response->assertOk()->assertJsonPath('operations.0.state', ExaminationAnswerSyncOperation::STATE_ACKNOWLEDGED)->assertJsonPath('operations.1.state', ExaminationAnswerSyncOperation::STATE_STALE);
    expect(ExaminationAttemptAnswer::query()->where('examination_attempt_id', $attempt->id)->firstOrFail()->client_sequence)->toBe(2);
});

it('finalizes an expired attempt before rejecting a late offline operation', function () {
    $context = b11Context();
    $this->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start");
    $attempt = ExaminationAttempt::query()->firstOrFail();
    $attempt->update(['deadline_at' => now()->subMinute()]);
    expect($attempt->fresh()->deadline_at->isPast())->toBeTrue();

    $response = $this->actingAs($context['studentUser'])->postJson("/student/examinations/attempts/{$attempt->id}/offline/synchronize", ['operations' => [[
        'operation_id' => (string) Str::uuid(),
        'approved_version_id' => $attempt->examination_approved_version_id,
        'question_index' => 1,
        'client_sequence' => 1,
        'objective_option_key' => 'B',
    ]]]);

    $response->assertOk()->assertJsonPath('operations.0.state', ExaminationAnswerSyncOperation::STATE_REJECTED);
    expect($attempt->fresh()->status)->toBe(ExaminationAttempt::STATUS_SUBMITTED)->and($attempt->fresh()->submission_reason)->toBe('deadline');
});
