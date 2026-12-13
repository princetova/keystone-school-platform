<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationDraft;
use App\Models\ExaminationPaperTheoryAssessment;
use App\Models\ExaminationQuestion;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Services\ExaminationApprovalService;
use App\Services\ExaminationResultManagementService;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array<string,mixed> */
function hybridContext(): array
{
    $admin = User::factory()->create(['email_verified_at' => now(), 'can_approve_examinations' => true, 'can_access_administrative_portal' => true, 'can_review_examination_results' => true, 'can_approve_examination_results' => true, 'can_publish_examination_results' => true]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Hybrid', 'last_name' => 'Teacher', 'email' => $teacherUser->email, 'verified_by_user_id' => $admin->id, 'verified_at' => now(), 'activated_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $admin->id, 'updated_by_user_id' => $admin->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Senior Secondary One', 'code' => 'SS1', 'sort_order' => 1, 'created_by_user_id' => $admin->id]);
    $subject = Subject::query()->create(['name' => 'English Language', 'code' => 'ENG', 'created_by_user_id' => $admin->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $admin->id]);
    TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $admin->id]);
    $draft = ExaminationDraft::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'examination_type' => 'Midterm', 'response_mode' => ExaminationDraft::RESPONSE_MODE_HYBRID, 'title' => 'Hybrid English Test', 'duration_minutes' => 30, 'expected_objective_count' => 1, 'expected_theory_count' => 1, 'expected_total_marks' => 100, 'state' => ExaminationDraft::STATE_SUBMITTED, 'revision_number' => 1, 'submitted_at' => now()]);
    $objective = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'objective', 'sequence' => 1, 'number_label' => '1', 'prompt' => 'Choose the correct answer.', 'marks' => 40, 'correct_option_key' => 'A', 'source' => 'manual']);
    $objective->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => 'Correct'], ['option_key' => 'B', 'sequence' => 2, 'content' => 'Incorrect']]);
    ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'theory', 'sequence' => 2, 'number_label' => '2', 'prompt' => 'Explain your answer on paper.', 'marks' => 60, 'source' => 'manual']);
    $studentUser = User::factory()->create(['email_verified_at' => now()]);
    $student = StudentRecord::query()->create(['student_reference' => 'KS/KS/26/0801', 'first_name' => 'Hybrid', 'last_name' => 'Student', 'registration_number' => 'KS/KS/26/0801', 'admission_section' => 'senior', 'admission_year' => 2026, 'registration_sequence' => 801, 'parent_registered_phone' => '08000000801', 'name' => 'Hybrid Student', 'email' => $studentUser->email, 'verified_at' => now(), 'user_id' => $studentUser->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $student->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now(), 'created_by_user_id' => $admin->id]);
    $approval = app(ExaminationApprovalService::class);
    $approval->decide($admin, $draft, 'approve', null);
    $schedule = $approval->schedule($admin, $draft, ['opens_at' => now('Africa/Lagos')->subMinutes(5)->format('Y-m-d\\TH:i'), 'closes_at' => now('Africa/Lagos')->addMinutes(60)->format('Y-m-d\\TH:i'), 'duration_minutes' => 30]);

    return compact('admin', 'teacherUser', 'teacher', 'studentUser', 'student', 'schedule');
}

function hybridSubmitted(array $context): ExaminationAttempt
{
    test()->actingAs($context['studentUser'])->post("/student/examinations/{$context['schedule']->id}/start")->assertRedirect();
    $attempt = ExaminationAttempt::query()->firstOrFail();
    test()->actingAs($context['studentUser'])->get(route('student.examinations.attempts.show', $attempt))->assertInertia(fn (Assert $page) => $page->component('student/examinations/Attempt')->where('attempt.response_mode', 'hybrid')->has('questions', 1));
    test()->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/2", ['client_sequence' => 1, 'theory_text' => 'Should remain on paper.'])->assertStatus(422);
    test()->actingAs($context['studentUser'])->putJson("/student/examinations/attempts/{$attempt->id}/answers/1", ['client_sequence' => 1, 'objective_option_key' => 'A'])->assertOk();
    test()->actingAs($context['studentUser'])->post("/student/examinations/attempts/{$attempt->id}/submit", ['confirmed' => true])->assertRedirect();

    return $attempt->fresh(['approvedVersion', 'markingRun', 'paperTheoryAssessment']);
}

it('runs objective CBT and paper theory through one server-calculated result', function () {
    $context = hybridContext();
    $attempt = hybridSubmitted($context);
    $assessment = $attempt->paperTheoryAssessment;
    expect($assessment)->not->toBeNull()->and($assessment->status)->toBe(ExaminationPaperTheoryAssessment::STATUS_AWAITING_SCRIPT);

    $this->actingAs($context['teacherUser'])->putJson(route('teacher.examinations.scripts.paper-theory.save', $attempt), ['status' => ExaminationPaperTheoryAssessment::STATUS_MARKED, 'awarded_marks' => '45.00'])->assertOk();
    $this->actingAs($context['teacherUser'])->postJson(route('teacher.examinations.scripts.paper-theory.finalize', $attempt))->assertOk();
    $result = app(ExaminationResultManagementService::class)->ensureVersion($attempt->fresh());

    expect($result)->not->toBeNull()->and($result->objective_obtained)->toBe('40.00')->and($result->theory_obtained)->toBe('45.00')->and($result->total_obtained)->toBe('85.00')->and($result->percentage)->toBe('85.00');
    $this->actingAs($context['admin'])->post("/admin/results/{$result->id}/approve")->assertRedirect();
    $this->actingAs($context['admin'])->post("/admin/results/{$result->id}/publish")->assertRedirect();
    $this->actingAs($context['studentUser'])->get('/student/results')->assertInertia(fn (Assert $page) => $page->where('results.0.total_obtained', '85.00'));
});

it('blocks missing or invalid paper theory marks and preserves assignment isolation', function () {
    $context = hybridContext();
    $attempt = hybridSubmitted($context);
    $service = app(ExaminationResultManagementService::class);
    expect($service->ensureVersion($attempt))->toBeNull();
    $this->actingAs($context['teacherUser'])->putJson(route('teacher.examinations.scripts.paper-theory.save', $attempt), ['status' => ExaminationPaperTheoryAssessment::STATUS_MARKED, 'awarded_marks' => '61'])->assertStatus(422);
    $other = User::factory()->create(['email_verified_at' => now()]);
    TeacherRecord::query()->create(['user_id' => $other->id, 'first_name' => 'Other', 'last_name' => 'Teacher', 'email' => $other->email, 'verified_by_user_id' => $context['admin']->id, 'verified_at' => now(), 'activated_at' => now()]);
    $this->actingAs($other)->get(route('teacher.examinations.scripts.show', $attempt))->assertForbidden();
});
