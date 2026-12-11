<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationDraft;
use App\Models\ExaminationQuestion;
use App\Models\ExaminationResultVersion;
use App\Models\GuardianRecord;
use App\Models\GuardianStudentLink;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Services\ExaminationApprovalService;
use App\Services\ExaminationResultManagementService;
use App\Services\ExaminationTheoryMarkingService;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array<string,mixed> */
function b9Context(): array
{
    $staff = User::factory()->create(['email_verified_at' => now(), 'can_approve_examinations' => true, 'can_access_administrative_portal' => true, 'can_review_examination_results' => true, 'can_approve_examination_results' => true, 'can_publish_examination_results' => true]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Result', 'last_name' => 'Teacher', 'email' => $teacherUser->email, 'verified_by_user_id' => $staff->id, 'verified_at' => now(), 'activated_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $staff->id, 'updated_by_user_id' => $staff->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Senior Secondary One', 'code' => 'SS1', 'sort_order' => 1, 'created_by_user_id' => $staff->id]);
    $subject = Subject::query()->create(['name' => 'English Language', 'code' => 'ENG', 'created_by_user_id' => $staff->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $staff->id]);
    TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $staff->id]);
    $draft = ExaminationDraft::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'examination_type' => 'Midterm', 'title' => 'English Result Test', 'duration_minutes' => 30, 'expected_objective_count' => 1, 'expected_theory_count' => 1, 'expected_total_marks' => 6, 'state' => ExaminationDraft::STATE_SUBMITTED, 'revision_number' => 1, 'submitted_at' => now()]);
    $objective = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'objective', 'sequence' => 1, 'number_label' => '1', 'prompt' => 'Choose.', 'marks' => 1, 'correct_option_key' => 'A', 'source' => 'manual']);
    $objective->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => 'Correct'], ['option_key' => 'B', 'sequence' => 2, 'content' => 'Incorrect']]);
    ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'theory', 'sequence' => 2, 'number_label' => '2', 'prompt' => 'Explain.', 'marks' => 5, 'correct_option_key' => null, 'source' => 'manual']);
    $studentUser = User::factory()->create(['email_verified_at' => now()]);
    $student = StudentRecord::query()->create(['student_reference' => 'KS/KS/26/0901', 'first_name' => 'Ada', 'last_name' => 'Result', 'registration_number' => 'KS/KS/26/0901', 'admission_section' => 'senior', 'admission_year' => 2026, 'registration_sequence' => 901, 'parent_registered_phone' => '08000000901', 'name' => 'Ada Result', 'email' => $studentUser->email, 'verified_at' => now(), 'user_id' => $studentUser->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now(), 'created_by_user_id' => $staff->id]);
    $approval = app(ExaminationApprovalService::class);
    $approval->decide($staff, $draft, 'approve', null);
    $schedule = $approval->schedule($staff, $draft, ['opens_at' => now('Africa/Lagos')->subMinutes(5)->format('Y-m-d\TH:i'), 'closes_at' => now('Africa/Lagos')->addMinutes(60)->format('Y-m-d\TH:i'), 'duration_minutes' => 30]);

    return compact('staff', 'teacherUser', 'studentUser', 'student', 'schedule');
}

function b9Submitted(array $context): ExaminationAttempt
{
    test()->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start")->assertRedirect();
    $attempt = ExaminationAttempt::query()->firstOrFail();
    test()->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 1, 'objective_option_key' => 'A'])->assertOk();
    test()->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();

    $teacher = $context['teacherUser'];
    $marking = app(ExaminationTheoryMarkingService::class);
    $marking->saveDraft($attempt->fresh(['approvedVersion']), 2, $teacher, ['awarded_marks' => '4.25']);
    $marking->finalize($attempt->fresh(['approvedVersion']), 2, $teacher);

    return $attempt->fresh(['approvedVersion', 'markingRun', 'theoryMarks']);
}

function b9SubmittedWithoutTheory(array $context): ExaminationAttempt
{
    test()->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start")->assertRedirect();
    $attempt = ExaminationAttempt::query()->firstOrFail();
    test()->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 1, 'objective_option_key' => 'A'])->assertOk();
    test()->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();

    return $attempt->fresh(['approvedVersion', 'markingRun']);
}

it('calculates exact objective and finalized theory totals without exposing answer keys', function () {
    $context = b9Context();
    $attempt = b9Submitted($context);
    $result = app(ExaminationResultManagementService::class)->ensureVersion($attempt);

    expect($result)->not->toBeNull()
        ->and($result->status)->toBe(ExaminationResultVersion::STATUS_AWAITING_ADMIN_REVIEW)
        ->and($result->objective_obtained)->toBe('1.00')
        ->and($result->theory_obtained)->toBe('4.25')
        ->and($result->total_obtained)->toBe('5.25')
        ->and($result->total_maximum)->toBe('6.00')
        ->and($result->percentage)->toBe('87.50')
        ->and($result->snapshot['questions']['objective'][0])->not->toHaveKey('correct_option_key');
});

it('requires explicit moderation and prevents duplicate publication', function () {
    $context = b9Context();
    $attempt = b9Submitted($context);
    $service = app(ExaminationResultManagementService::class);
    $result = $service->ensureVersion($attempt);
    $admin = $context['staff'];

    $this->actingAs($admin)->get('/admin/results')->assertOk()->assertInertia(fn (Assert $page) => $page->component('admin/Results')->where('results.0.result_id', $result->id));
    $this->actingAs($admin)->post("/admin/results/{$result->id}/approve")->assertRedirect();
    $this->actingAs($admin)->post("/admin/results/{$result->id}/publish")->assertRedirect();
    expect($result->fresh()->status)->toBe(ExaminationResultVersion::STATUS_PUBLISHED);
    $this->actingAs($admin)->post("/admin/results/{$result->id}/publish")->assertSessionHasErrors('result');
});

it('does not create a publishable result while theory marking is incomplete', function () {
    $context = b9Context();
    $attempt = b9SubmittedWithoutTheory($context);
    $service = app(ExaminationResultManagementService::class);

    expect($service->ensureVersion($attempt))->toBeNull();
    $this->actingAs($context['studentUser'])->get('/student/results')->assertInertia(fn (Assert $page) => $page->component('student/Results')->where('results', []));
    $unprivileged = User::factory()->create(['email_verified_at' => now(), 'can_access_administrative_portal' => true]);
    $this->actingAs($unprivileged)->get('/admin/results')->assertForbidden();
});

it('audits return-for-correction and keeps the snapshot private', function () {
    $context = b9Context();
    $attempt = b9Submitted($context);
    $result = app(ExaminationResultManagementService::class)->ensureVersion($attempt);

    $this->actingAs($context['staff'])->post("/admin/results/{$result->id}/return", ['reason' => 'Theory response requires authorized teacher review.'])->assertRedirect();
    expect($result->fresh()->status)->toBe(ExaminationResultVersion::STATUS_RETURNED)
        ->and($result->fresh()->events()->where('event_type', 'result_status_changed')->exists())->toBeTrue();
    $this->actingAs($context['studentUser'])->get('/student/results')->assertInertia(fn (Assert $page) => $page->where('results', []));
});

it('exposes only published results to the owning student and active guardian link', function () {
    $context = b9Context();
    $attempt = b9Submitted($context);
    $service = app(ExaminationResultManagementService::class);
    $result = $service->ensureVersion($attempt);
    $service->transition($result, ExaminationResultVersion::STATUS_APPROVED, $context['staff']);
    $service->transition($result->fresh(), ExaminationResultVersion::STATUS_PUBLISHED, $context['staff']);

    $this->actingAs($context['studentUser'])->get('/student/results')->assertInertia(fn (Assert $page) => $page->component('student/Results')->where('results.0.id', $result->id));
    $guardianUser = User::factory()->create(['email_verified_at' => now()]);
    $guardian = GuardianRecord::query()->create(['user_id' => $guardianUser->id, 'first_name' => 'Grace', 'last_name' => 'Guardian', 'registered_phone' => '08000000001', 'verified_at' => now(), 'activated_at' => now()]);
    $link = GuardianStudentLink::query()->create(['guardian_record_id' => $guardian->id, 'student_record_id' => $context['student']->id, 'authorized_at' => now(), 'authorized_by_user_id' => $context['staff']->id]);
    $this->actingAs($guardianUser)->get('/parent')->assertInertia(fn (Assert $page) => $page->component('parent/Dashboard')->where('results.status', 'available')->where('results.items.0.id', $result->id));
    $link->update(['revoked_at' => now()]);
    $this->actingAs($guardianUser)->get('/parent')->assertForbidden();
});
