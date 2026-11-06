<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\ExaminationApprovedVersion;
use App\Models\ExaminationDraft;
use App\Models\ExaminationQuestion;
use App\Models\ExaminationReviewEvent;
use App\Models\ExaminationSchedule;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use App\Services\ExaminationApprovalService;
use Illuminate\Support\Facades\DB;
use Inertia\Testing\AssertableInertia as Assert;

function b5Context(): array
{
    $staff = User::factory()->create(['email_verified_at' => now(), 'can_approve_examinations' => true]);
    $teacherUser = User::factory()->create(['email_verified_at' => now()]);
    $teacher = TeacherRecord::query()->create(['user_id' => $teacherUser->id, 'first_name' => 'Grace', 'last_name' => 'Okon', 'email' => 'grace.okon@example.test', 'verified_by_user_id' => $staff->id, 'verified_at' => now(), 'activated_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $staff->id, 'updated_by_user_id' => $staff->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Senior Secondary One', 'code' => 'SS1', 'sort_order' => 1, 'created_by_user_id' => $staff->id]);
    $subject = Subject::query()->create(['name' => 'Mathematics', 'code' => 'MTH', 'created_by_user_id' => $staff->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $staff->id]);
    TeachingAssignment::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'status' => TeachingAssignment::STATUS_ASSIGNED, 'current_marker' => 1, 'assigned_at' => now(), 'created_by_user_id' => $staff->id]);
    $draft = ExaminationDraft::query()->create(['teacher_record_id' => $teacher->id, 'academic_offering_id' => $offering->id, 'examination_type' => 'Midterm', 'title' => 'Mathematics Midterm', 'duration_minutes' => 60, 'expected_objective_count' => 1, 'expected_theory_count' => 0, 'expected_total_marks' => 2, 'state' => ExaminationDraft::STATE_SUBMITTED, 'revision_number' => 3, 'submitted_at' => now()]);
    $question = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'question_type' => 'objective', 'sequence' => 1, 'number_label' => '1', 'prompt' => 'What is 2 + 2?', 'marks' => 2, 'correct_option_key' => 'B', 'source' => 'manual']);
    $question->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => '3'], ['option_key' => 'B', 'sequence' => 2, 'content' => '4']]);

    return compact('staff', 'teacherUser', 'teacher', 'session', 'grade', 'subject', 'offering', 'draft');
}

function b5Student(array $context): User
{
    $user = User::factory()->create(['email_verified_at' => now()]);
    $record = StudentRecord::query()->create(['student_reference' => 'KS/KS/26/0091', 'first_name' => 'Ada', 'last_name' => 'James', 'registration_number' => 'KS/KS/26/0091', 'admission_section' => 'senior', 'admission_year' => 2026, 'registration_sequence' => 91, 'parent_registered_phone' => '08012345678', 'name' => 'Ada James', 'email' => $user->email, 'verified_at' => now(), 'user_id' => $user->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $record->id, 'academic_session_id' => $context['session']->id, 'school_grade_id' => $context['grade']->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'effective_on' => now(), 'created_by_user_id' => $context['staff']->id]);

    return $user;
}

it('protects approval routes with a verified explicit default-deny capability', function () {
    $context = b5Context();
    $this->get('/staff/examinations')->assertRedirect('/login');
    $this->actingAs(User::factory()->create(['email_verified_at' => now(), 'can_approve_examinations' => false]))->get('/staff/examinations')->assertForbidden();
    $this->actingAs($context['teacherUser'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'approve'])->assertForbidden();
    $this->actingAs($context['staff'])->get('/staff/examinations')->assertOk()->assertInertia(fn (Assert $page) => $page->component('staff/examinations/Index')->where('papers.0.title', 'Mathematics Midterm'));
});

it('does not let public registration self-assign examination approval authority', function () {
    $this->post(route('register.store'), ['name' => 'Applicant', 'email' => 'b5-applicant@example.test', 'password' => 'A-secure-applicant-password-2026!', 'password_confirmation' => 'A-secure-applicant-password-2026!', 'registration_intent' => 'admissions', 'applicant_account_acknowledged' => true, 'can_approve_examinations' => true])->assertRedirect();
    expect(User::query()->where('email', 'b5-applicant@example.test')->firstOrFail()->can_approve_examinations)->toBeFalse();
});

it('requires reasons for return and rejection and records an audited correction cycle', function () {
    $context = b5Context();
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'return', 'reason' => ''])->assertSessionHasErrors('reason');
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'return', 'reason' => 'Correct the answer key.'])->assertSessionHasNoErrors();
    expect($context['draft']->fresh()->state)->toBe(ExaminationDraft::STATE_RETURNED)
        ->and(ExaminationReviewEvent::query()->firstOrFail()->reason)->toBe('Correct the answer key.');
    $this->actingAs($context['teacherUser'])->get("/teacher/examinations/{$context['draft']->id}/edit")->assertOk()->assertInertia(fn (Assert $page) => $page->where('can_edit', true)->where('review_events.0.reason', 'Correct the answer key.'));
});

it('approves exactly one immutable snapshot and prevents duplicate decisions', function () {
    $context = b5Context();
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'approve'])->assertSessionHasNoErrors();
    $version = ExaminationApprovedVersion::query()->firstOrFail();
    expect($context['draft']->fresh()->state)->toBe(ExaminationDraft::STATE_APPROVED)
        ->and($version->snapshot['questions'][0]['correct_option_key'])->toBe('B')
        ->and(strlen($version->content_hash))->toBe(64);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'approve'])->assertSessionHasErrors('decision');
    expect(fn () => $version->update(['content_hash' => str_repeat('0', 64)]))->toThrow(LogicException::class);
});

it('rejects invalid schedules and creates enrollment eligibility', function () {
    $context = b5Context();
    $student = b5Student($context);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'approve'])->assertSessionHasNoErrors();
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/schedule", ['opens_at' => now('Africa/Lagos')->addDay()->format('Y-m-d\TH:i'), 'closes_at' => now('Africa/Lagos')->addDay()->addMinutes(30)->format('Y-m-d\TH:i'), 'duration_minutes' => 60])->assertSessionHasErrors('duration_minutes');
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/schedule", ['opens_at' => now('Africa/Lagos')->addDay()->format('Y-m-d\TH:i'), 'closes_at' => now('Africa/Lagos')->addDay()->addHours(2)->format('Y-m-d\TH:i'), 'duration_minutes' => 60])->assertSessionHasNoErrors();
    expect(ExaminationSchedule::query()->count())->toBe(1)->and(ExaminationSchedule::query()->firstOrFail()->eligibilities()->where('status', 'eligible')->count())->toBe(1);
    $this->actingAs($student)->get('/student')->assertOk();
});

it('prevents overlapping schedules for the same academic offering', function () {
    $context = b5Context();
    $open = now('Africa/Lagos')->addDay();
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'approve']);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/schedule", ['opens_at' => $open->format('Y-m-d\TH:i'), 'closes_at' => $open->addHours(2)->format('Y-m-d\TH:i'), 'duration_minutes' => 60])->assertSessionHasNoErrors();

    $second = $context['draft']->replicate(['state', 'revision_number', 'submitted_at']);
    $second->title = 'Mathematics Second Paper';
    $second->state = ExaminationDraft::STATE_SUBMITTED;
    $second->revision_number = 1;
    $second->submitted_at = now();
    $second->save();
    $question = ExaminationQuestion::query()->create(['examination_draft_id' => $second->id, 'question_type' => 'objective', 'sequence' => 1, 'number_label' => '1', 'prompt' => 'What is 3 + 3?', 'marks' => 2, 'correct_option_key' => 'A', 'source' => 'manual']);
    $question->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => '6'], ['option_key' => 'B', 'sequence' => 2, 'content' => '7']]);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$second->id}/decision", ['decision' => 'approve'])->assertSessionHasNoErrors();
    $this->actingAs($context['staff'])->post("/staff/examinations/{$second->id}/schedule", ['opens_at' => $open->addMinutes(30)->format('Y-m-d\TH:i'), 'closes_at' => $open->addHours(3)->format('Y-m-d\TH:i'), 'duration_minutes' => 60])->assertSessionHasErrors('opens_at');
    expect(ExaminationSchedule::query()->count())->toBe(1);
});

it('exposes only eligible schedule metadata to the student dashboard and never paper content', function () {
    $context = b5Context();
    $student = b5Student($context);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'approve']);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/schedule", ['opens_at' => now('Africa/Lagos')->addHour()->format('Y-m-d\TH:i'), 'closes_at' => now('Africa/Lagos')->addHours(3)->format('Y-m-d\TH:i'), 'duration_minutes' => 60]);
    $this->actingAs($student)->get('/student')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->where('upcoming_examinations.0.title', 'Mathematics Midterm')
        ->where('upcoming_examinations.0.subject', 'Mathematics')
        ->missing('upcoming_examinations.0.questions')
        ->missing('upcoming_examinations.0.correct_option_key'));
});

it('enforces scheduled available and closed time boundaries with server time', function () {
    $context = b5Context();
    b5Student($context);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'approve']);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/schedule", ['opens_at' => now('Africa/Lagos')->addHour()->format('Y-m-d\TH:i'), 'closes_at' => now('Africa/Lagos')->addHours(3)->format('Y-m-d\TH:i'), 'duration_minutes' => 60]);
    $schedule = ExaminationSchedule::query()->firstOrFail();
    $service = app(ExaminationApprovalService::class);
    expect($service->synchronizeState($schedule->fresh()))->toBe(ExaminationSchedule::STATE_SCHEDULED);
    $this->travelTo($schedule->opens_at->addMinute());
    expect($service->synchronizeState($schedule->fresh()))->toBe(ExaminationSchedule::STATE_AVAILABLE)
        ->and($context['draft']->fresh()->state)->toBe(ExaminationDraft::STATE_AVAILABLE);
    $this->travelTo($schedule->closes_at);
    expect($service->synchronizeState($schedule->fresh()))->toBe(ExaminationSchedule::STATE_CLOSED)
        ->and($context['draft']->fresh()->state)->toBe(ExaminationDraft::STATE_CLOSED);
});

it('re-evaluates eligibility after an enrollment change and keeps an append-only audit', function () {
    $context = b5Context();
    b5Student($context);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'approve']);
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/schedule", ['opens_at' => now('Africa/Lagos')->addHour()->format('Y-m-d\TH:i'), 'closes_at' => now('Africa/Lagos')->addHours(3)->format('Y-m-d\TH:i'), 'duration_minutes' => 60]);
    $schedule = ExaminationSchedule::query()->firstOrFail();
    StudentEnrollment::query()->update(['status' => StudentEnrollment::STATUS_SUPERSEDED, 'current_marker' => null]);
    app(ExaminationApprovalService::class)->refreshEligibility($schedule);
    expect($schedule->eligibilities()->firstOrFail()->status)->toBe('ineligible')
        ->and(DB::table('examination_eligibility_events')->where('examination_schedule_id', $schedule->id)->count())->toBe(2);
});

it('rejects papers with an audited reason and never creates an approved version', function () {
    $context = b5Context();
    $this->actingAs($context['staff'])->post("/staff/examinations/{$context['draft']->id}/decision", ['decision' => 'reject', 'reason' => 'Paper does not meet the approved assessment brief.'])->assertSessionHasNoErrors();
    expect($context['draft']->fresh()->state)->toBe(ExaminationDraft::STATE_REJECTED)
        ->and(ExaminationApprovedVersion::query()->count())->toBe(0)
        ->and(ExaminationReviewEvent::query()->firstOrFail()->action)->toBe('reject');
});
