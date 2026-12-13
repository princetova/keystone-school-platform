<?php

namespace App\Services;

use App\Models\ExaminationApprovedVersion;
use App\Models\ExaminationDraft;
use App\Models\ExaminationReviewEvent;
use App\Models\ExaminationSchedule;
use App\Models\ExaminationScheduleEligibility;
use App\Models\StudentEnrollment;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ExaminationApprovalService
{
    public function decide(User $actor, ExaminationDraft $draft, string $action, ?string $reason): void
    {
        DB::transaction(function () use ($actor, $draft, $action, $reason): void {
            $locked = ExaminationDraft::query()->lockForUpdate()->findOrFail($draft->id);
            if ($locked->state !== ExaminationDraft::STATE_SUBMITTED) {
                throw ValidationException::withMessages(['decision' => 'Only a currently submitted examination can be reviewed.']);
            }
            if (in_array($action, ['return', 'reject'], true) && trim((string) $reason) === '') {
                throw ValidationException::withMessages(['reason' => 'A clear reason is required for this decision.']);
            }
            $to = match ($action) {
                'approve' => ExaminationDraft::STATE_APPROVED,
                'return' => ExaminationDraft::STATE_RETURNED,
                'reject' => ExaminationDraft::STATE_REJECTED,
                default => throw ValidationException::withMessages(['decision' => 'Choose a valid review decision.']),
            };
            $version = null;
            if ($action === 'approve') {
                $locked->load('questions.options');
                $snapshot = $this->snapshot($locked);
                $version = ExaminationApprovedVersion::query()->create([
                    'examination_draft_id' => $locked->id,
                    'version_number' => ((int) ExaminationApprovedVersion::query()->where('examination_draft_id', $locked->id)->max('version_number')) + 1,
                    'draft_revision_number' => $locked->revision_number,
                    'snapshot' => $snapshot,
                    'content_hash' => hash('sha256', json_encode($snapshot, JSON_THROW_ON_ERROR)),
                    'approved_by_user_id' => $actor->id,
                    'approved_at' => now(),
                ]);
            }
            $from = $locked->state;
            $locked->update(['state' => $to]);
            $this->event($locked, $actor, $action, $from, $to, $reason, ['approved_version_id' => $version?->id]);
        });
    }

    /** @param array{opens_at:string,closes_at:string,duration_minutes:int,instructions?:string|null} $data */
    public function schedule(User $actor, ExaminationDraft $draft, array $data): ExaminationSchedule
    {
        return DB::transaction(function () use ($actor, $draft, $data): ExaminationSchedule {
            $locked = ExaminationDraft::query()->lockForUpdate()->findOrFail($draft->id);
            if ($locked->state !== ExaminationDraft::STATE_APPROVED) {
                throw ValidationException::withMessages(['schedule' => 'Only an approved examination can be scheduled.']);
            }
            $version = ExaminationApprovedVersion::query()->where('examination_draft_id', $locked->id)->latest('version_number')->lockForUpdate()->firstOrFail();
            $opens = CarbonImmutable::parse($data['opens_at'], 'Africa/Lagos')->utc();
            $closes = CarbonImmutable::parse($data['closes_at'], 'Africa/Lagos')->utc();
            if ($opens->greaterThanOrEqualTo($closes)) {
                throw ValidationException::withMessages(['closes_at' => 'Closing time must be after opening time.']);
            }
            if ($opens->diffInMinutes($closes) < (int) $data['duration_minutes']) {
                throw ValidationException::withMessages(['duration_minutes' => 'The availability window must allow the full examination duration.']);
            }
            $conflict = ExaminationSchedule::query()->where('academic_offering_id', $locked->academic_offering_id)
                ->lockForUpdate()
                ->where('opens_at', '<', $closes)->where('closes_at', '>', $opens)->exists();
            if ($conflict) {
                throw ValidationException::withMessages(['opens_at' => 'This offering already has an overlapping examination schedule.']);
            }
            $schedule = ExaminationSchedule::query()->create([
                'examination_approved_version_id' => $version->id,
                'academic_offering_id' => $locked->academic_offering_id,
                'opens_at' => $opens,
                'closes_at' => $closes,
                'duration_minutes' => $data['duration_minutes'],
                'instructions' => trim((string) ($data['instructions'] ?? '')) ?: null,
                'state' => ExaminationSchedule::STATE_SCHEDULED,
                'created_by_user_id' => $actor->id,
            ]);
            $this->refreshEligibility($schedule);
            $from = $locked->state;
            $locked->update(['state' => ExaminationDraft::STATE_SCHEDULED]);
            $this->event($locked, $actor, 'schedule', $from, ExaminationDraft::STATE_SCHEDULED, null, ['schedule_id' => $schedule->id]);

            return $schedule;
        });
    }

    public function refreshEligibility(ExaminationSchedule $schedule): void
    {
        $offering = $schedule->academicOffering()->firstOrFail();
        $enrollments = StudentEnrollment::query()->where('academic_session_id', $offering->academic_session_id)
            ->where('school_grade_id', $offering->school_grade_id)->where('status', StudentEnrollment::STATUS_ENROLLED)
            ->where('current_marker', 1)->get();
        $eligibleIds = $enrollments->pluck('student_record_id');
        $removed = ExaminationScheduleEligibility::query()->where('examination_schedule_id', $schedule->id)
            ->whereNotIn('student_record_id', $eligibleIds)->where('status', 'eligible')->get();
        ExaminationScheduleEligibility::query()->whereKey($removed->pluck('id'))->update(['status' => 'ineligible', 'reason' => 'Enrollment no longer matches the scheduled session and grade.', 'evaluated_at' => now()]);
        foreach ($removed as $eligibility) {
            DB::table('examination_eligibility_events')->insert([
                'examination_schedule_id' => $schedule->id,
                'student_record_id' => $eligibility->student_record_id,
                'student_enrollment_id' => $eligibility->student_enrollment_id,
                'status' => 'ineligible',
                'reason' => 'Enrollment no longer matches the scheduled session and grade.',
                'created_at' => now(),
            ]);
        }
        foreach ($enrollments as $enrollment) {
            ExaminationScheduleEligibility::query()->updateOrCreate(
                ['examination_schedule_id' => $schedule->id, 'student_record_id' => $enrollment->student_record_id],
                ['student_enrollment_id' => $enrollment->id, 'status' => 'eligible', 'reason' => 'Verified current enrollment matches the scheduled session and grade.', 'evaluated_at' => now()],
            );
            DB::table('examination_eligibility_events')->insert([
                'examination_schedule_id' => $schedule->id,
                'student_record_id' => $enrollment->student_record_id,
                'student_enrollment_id' => $enrollment->id,
                'status' => 'eligible',
                'reason' => 'Verified current enrollment matches the scheduled session and grade.',
                'created_at' => now(),
            ]);
        }
    }

    public function synchronizeState(ExaminationSchedule $schedule): string
    {
        $state = now()->lt($schedule->opens_at) ? ExaminationSchedule::STATE_SCHEDULED : (now()->gte($schedule->closes_at) ? ExaminationSchedule::STATE_CLOSED : ExaminationSchedule::STATE_AVAILABLE);
        if ($schedule->state !== $state) {
            $schedule->update(['state' => $state]);
        }
        $draftState = match ($state) {
            ExaminationSchedule::STATE_AVAILABLE => ExaminationDraft::STATE_AVAILABLE,
            ExaminationSchedule::STATE_CLOSED => ExaminationDraft::STATE_CLOSED,
            default => ExaminationDraft::STATE_SCHEDULED,
        };
        $draft = $schedule->approvedVersion->draft;
        if ($draft->state !== $draftState) {
            $draft->update(['state' => $draftState]);
        }

        return $state;
    }

    /** @return array<string, mixed> */
    private function snapshot(ExaminationDraft $draft): array
    {
        return ['metadata' => $draft->only(['academic_offering_id', 'examination_type', 'response_mode', 'title', 'duration_minutes', 'expected_objective_count', 'expected_theory_count', 'expected_total_marks']), 'questions' => $draft->questions->map(fn ($question) => $question->only(['parent_question_id', 'question_type', 'sequence', 'number_label', 'prompt', 'marks', 'correct_option_key']) + ['options' => $question->options->map->only(['option_key', 'sequence', 'content'])->values()->all()])->values()->all()];
    }

    /** @param array<string, mixed> $context */
    private function event(ExaminationDraft $draft, User $actor, string $action, string $from, string $to, ?string $reason, array $context): void
    {
        ExaminationReviewEvent::query()->create(['examination_draft_id' => $draft->id, 'actor_user_id' => $actor->id, 'action' => $action, 'from_state' => $from, 'to_state' => $to, 'draft_revision_number' => $draft->revision_number, 'reason' => $reason, 'context' => $context, 'created_at' => now()]);
    }
}
