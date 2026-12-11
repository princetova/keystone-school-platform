<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\ExaminationApprovedVersion;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationDraft;
use App\Models\ExaminationQuestionProblemReport;
use App\Models\ExaminationSchedule;
use App\Models\ExaminationScheduleEligibility;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function b10Context(): array
{
    $admin = User::factory()->create(['email_verified_at' => now(), 'can_access_administrative_portal' => true, 'can_approve_examinations' => true]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Monitor', 'last_name' => 'Teacher', 'email' => $teacherUser->email, 'verified_by_user_id' => $admin->id, 'verified_at' => now(), 'activated_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $admin->id, 'updated_by_user_id' => $admin->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Senior Secondary One', 'code' => 'SS1', 'sort_order' => 1, 'created_by_user_id' => $admin->id]);
    $subject = Subject::query()->create(['name' => 'Monitoring Mathematics', 'code' => 'MMTH', 'created_by_user_id' => $admin->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $admin->id]);
    $draft = ExaminationDraft::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'examination_type' => 'Mock', 'title' => 'Monitoring Mock', 'duration_minutes' => 60, 'expected_objective_count' => 0, 'expected_theory_count' => 0, 'expected_total_marks' => 0, 'state' => ExaminationDraft::STATE_SCHEDULED, 'revision_number' => 1]);
    $version = ExaminationApprovedVersion::query()->create(['examination_draft_id' => $draft->id, 'version_number' => 1, 'draft_revision_number' => 1, 'snapshot' => ['metadata' => ['title' => 'Monitoring Mock'], 'questions' => []], 'content_hash' => hash('sha256', 'monitoring'), 'approved_at' => now(), 'approved_by_user_id' => $admin->id]);
    $schedule = ExaminationSchedule::query()->create(['examination_approved_version_id' => $version->id, 'academic_offering_id' => $offering->id, 'opens_at' => now()->subMinutes(10), 'closes_at' => now()->addHour(), 'duration_minutes' => 60, 'state' => ExaminationSchedule::STATE_AVAILABLE, 'created_by_user_id' => $admin->id]);

    $students = collect(range(1, 4))->map(function (int $number) use ($admin, $session, $grade, $schedule): StudentRecord {
        $user = User::factory()->create(['email_verified_at' => now()]);
        $record = StudentRecord::query()->create(['student_reference' => 'KS/KS/26/'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'first_name' => 'Student', 'last_name' => (string) $number, 'registration_number' => 'KS/KS/26/'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'admission_section' => 'senior', 'admission_year' => 2026, 'registration_sequence' => $number, 'parent_registered_phone' => '0801234'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'name' => 'Student '.$number, 'email' => $user->email, 'verified_at' => now(), 'user_id' => $user->id, 'activated_at' => now()]);
        $enrollment = StudentEnrollment::query()->create(['student_record_id' => $record->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now(), 'created_by_user_id' => $admin->id]);
        ExaminationScheduleEligibility::query()->create(['examination_schedule_id' => $schedule->id, 'student_record_id' => $record->id, 'student_enrollment_id' => $enrollment->id, 'status' => 'eligible', 'reason' => 'current enrollment', 'evaluated_at' => now()]);

        return $record;
    });

    return compact('admin', 'schedule', 'students');
}

it('protects monitoring with explicit verified administrator authorization and never exposes paper content', function () {
    $context = b10Context();
    $this->get('/admin/examinations/monitoring')->assertRedirect('/login');
    $this->actingAs(User::factory()->create(['email_verified_at' => now(), 'can_access_administrative_portal' => true]))->get('/admin/examinations/monitoring')->assertForbidden();
    $this->actingAs($context['admin'])->get('/admin/examinations/monitoring')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('admin/examinations/Monitoring')
        ->where('selected_examination.title', 'Monitoring Mock')
        ->missing('selected_examination.questions')
        ->where('monitoring.rows.0.status', 'not_started'));
});

it('derives monitoring totals, stale contact and deadline states without double counting', function () {
    $context = b10Context();
    $students = $context['students'];
    $recent = ExaminationAttempt::query()->create(['examination_schedule_id' => $context['schedule']->id, 'examination_approved_version_id' => $context['schedule']->examination_approved_version_id, 'student_record_id' => $students[1]->id, 'status' => ExaminationAttempt::STATUS_IN_PROGRESS, 'started_at' => now()->subMinutes(8), 'deadline_at' => now()->addMinutes(52), 'last_activity_at' => now()->subSeconds(15)]);
    ExaminationAttempt::query()->create(['examination_schedule_id' => $context['schedule']->id, 'examination_approved_version_id' => $context['schedule']->examination_approved_version_id, 'student_record_id' => $students[2]->id, 'status' => ExaminationAttempt::STATUS_IN_PROGRESS, 'started_at' => now()->subMinutes(8), 'deadline_at' => now()->addMinutes(52), 'last_activity_at' => now()->subMinutes(5)]);
    $submitted = ExaminationAttempt::query()->create(['examination_schedule_id' => $context['schedule']->id, 'examination_approved_version_id' => $context['schedule']->examination_approved_version_id, 'student_record_id' => $students[3]->id, 'status' => ExaminationAttempt::STATUS_SUBMITTED, 'started_at' => now()->subMinutes(30), 'deadline_at' => now()->subMinute(), 'last_activity_at' => now()->subMinutes(2), 'submitted_at' => now()->subMinute(), 'submission_reason' => 'deadline', 'receipt_code' => fake()->uuid]);
    $outsiderUser = User::factory()->create(['email_verified_at' => now()]);
    $outsider = StudentRecord::query()->create(['student_reference' => 'KS/KS/26/9999', 'first_name' => 'Outsider', 'last_name' => 'Record', 'registration_number' => 'KS/KS/26/9999', 'admission_section' => 'senior', 'admission_year' => 2026, 'registration_sequence' => 9999, 'parent_registered_phone' => '08019999999', 'name' => 'Outsider Record', 'email' => $outsiderUser->email, 'verified_at' => now(), 'user_id' => $outsiderUser->id, 'activated_at' => now()]);
    ExaminationAttempt::query()->create(['examination_schedule_id' => $context['schedule']->id, 'examination_approved_version_id' => $context['schedule']->examination_approved_version_id, 'student_record_id' => $outsider->id, 'status' => ExaminationAttempt::STATUS_IN_PROGRESS, 'started_at' => now()->subMinutes(3), 'deadline_at' => now()->addMinutes(57), 'last_activity_at' => now()]);
    ExaminationQuestionProblemReport::query()->create(['examination_attempt_id' => $recent->id, 'question_index' => 1, 'category' => 'unclear_question', 'explanation' => 'Synthetic report']);
    $this->actingAs($context['admin'])->get('/admin/examinations/monitoring', ['examination' => $context['schedule']->id])->assertInertia(fn (Assert $page) => $page
        ->where('selected_examination.eligible', 4)
        ->where('selected_examination.started', 3)
        ->where('selected_examination.in_progress', 2)
        ->where('selected_examination.submitted', 1)
        ->where('selected_examination.not_started', 1)
        ->where('selected_examination.attention', 1)
        ->where('monitoring.rows.0.status', 'not_started')
        ->where('monitoring.rows.1.status', 'requires_attention')
        ->where('monitoring.rows.2.status', 'in_progress_stale')
        ->where('monitoring.rows.3.status', 'finalized_by_deadline'));
});

it('accepts an authorized heartbeat without changing answers or extending the deadline', function () {
    $context = b10Context();
    $student = $context['students'][0];
    $attempt = ExaminationAttempt::query()->create(['examination_schedule_id' => $context['schedule']->id, 'examination_approved_version_id' => $context['schedule']->examination_approved_version_id, 'student_record_id' => $student->id, 'status' => ExaminationAttempt::STATUS_IN_PROGRESS, 'started_at' => now()->subMinutes(2), 'deadline_at' => now()->addMinutes(30), 'last_activity_at' => now()->subMinute()]);
    $deadline = $attempt->deadline_at;
    $this->actingAs($student->user)->putJson("/student/examinations/attempts/{$attempt->id}/heartbeat")->assertOk()->assertJsonPath('acknowledged', true);
    expect($attempt->fresh()->last_activity_at->greaterThan(now()->subSeconds(5)))->toBeTrue()->and($attempt->fresh()->deadline_at->equalTo($deadline))->toBeTrue();
});
