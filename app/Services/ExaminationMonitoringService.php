<?php

namespace App\Services;

use App\Models\ExaminationAttempt;
use App\Models\ExaminationSchedule;
use App\Models\ExaminationScheduleEligibility;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as ConcretePaginator;

final class ExaminationMonitoringService
{
    private const STATUS_NOT_STARTED = 'not_started';

    private const STATUS_RECENT = 'in_progress_recent';

    private const STATUS_STALE = 'in_progress_stale';

    private const STATUS_SUBMITTED = 'submitted';

    private const STATUS_DEADLINE = 'finalized_by_deadline';

    private const STATUS_ATTENTION = 'requires_attention';

    /** @return array<string, mixed> */
    public function dashboard(Request $request): array
    {
        $now = CarbonImmutable::now();
        $staleSeconds = (int) config('keystone.examinations.monitoring_stale_seconds', 90);
        $schedules = ExaminationSchedule::query()
            ->with([
                'approvedVersion.draft.academicOffering.academicSession:id,name',
                'approvedVersion.draft.academicOffering.schoolGrade:id,name',
                'approvedVersion.draft.academicOffering.subject:id,name',
            ])
            ->latest('opens_at')
            ->get();

        $scheduleIds = $schedules->modelKeys();
        $attempts = ExaminationAttempt::query()
            ->whereIn('examination_schedule_id', $scheduleIds)
            ->with([
                'studentRecord:id,first_name,last_name,registration_number',
                'problemReports:id,examination_attempt_id,question_index,category,created_at',
                'flags:id,examination_attempt_id,question_index,marked_for_review',
            ])
            ->get()
            ->groupBy('examination_schedule_id');
        $eligibleStudentIds = ExaminationScheduleEligibility::query()
            ->whereIn('examination_schedule_id', $scheduleIds)
            ->where('status', 'eligible')
            ->get(['examination_schedule_id', 'student_record_id'])
            ->groupBy('examination_schedule_id')
            ->map(fn ($rows) => $rows->pluck('student_record_id')->unique()->values());

        $summaries = $schedules->map(function (ExaminationSchedule $schedule) use ($attempts, $eligibleStudentIds, $now): array {
            $eligibleIds = $eligibleStudentIds->get($schedule->id, collect());
            $scheduleAttempts = $attempts->get($schedule->id, collect())->filter(fn (ExaminationAttempt $attempt): bool => $eligibleIds->contains($attempt->student_record_id));
            $eligible = $eligibleIds->count();
            $started = $scheduleAttempts->count();
            $submitted = $scheduleAttempts->where('status', ExaminationAttempt::STATUS_SUBMITTED)->count();
            $inProgress = $scheduleAttempts->where('status', ExaminationAttempt::STATUS_IN_PROGRESS)->count();
            $attention = $scheduleAttempts->filter(fn (ExaminationAttempt $attempt): bool => $this->requiresAttention($attempt))->count();

            return $this->scheduleSummary($schedule, [
                'eligible' => $eligible,
                'started' => $started,
                'submitted' => $submitted,
                'in_progress' => $inProgress,
                'not_started' => max(0, $eligible - $started),
                'attention' => $attention,
            ], $now);
        })->values();

        $groups = [
            'upcoming' => $summaries->where('group', 'upcoming')->values(),
            'active' => $summaries->where('group', 'active')->values(),
            'completed' => $summaries->where('group', 'completed')->values(),
            'attention' => $summaries->filter(fn (array $summary): bool => $summary['attention'] > 0)->values(),
        ];

        $selectedId = $request->integer('examination') ?: ($summaries->first()['id'] ?? null);
        $selected = $summaries->firstWhere('id', $selectedId);
        $monitoring = null;
        if ($selected !== null) {
            $monitoring = $this->studentRows($request, (int) $selected['id'], $now, $staleSeconds);
        }

        return [
            'examinations' => $summaries,
            'groups' => $groups,
            'selected_examination' => $selected,
            'monitoring' => $monitoring,
            'filters' => [
                'examination' => $selectedId,
                'status' => $request->string('status')->toString(),
                'search' => $request->string('search')->toString(),
            ],
            'stale_after_seconds' => $staleSeconds,
            'last_updated_at' => $now->toIso8601String(),
        ];
    }

    /**
     * @param  array{eligible:int,started:int,submitted:int,in_progress:int,not_started:int,attention:int}  $counts
     * @return array<string, mixed>
     */
    private function scheduleSummary(ExaminationSchedule $schedule, array $counts, CarbonImmutable $now): array
    {
        $active = $counts['in_progress'] > 0 || ($now->greaterThanOrEqualTo($schedule->opens_at) && $now->lessThan($schedule->closes_at));
        $group = $now->lessThan($schedule->opens_at) ? 'upcoming' : ($active ? 'active' : 'completed');
        $offering = $schedule->approvedVersion->draft->academicOffering;

        return [
            'id' => $schedule->id,
            'title' => (string) ($schedule->approvedVersion->snapshot['metadata']['title'] ?? $schedule->approvedVersion->draft->title),
            'subject' => $offering->subject->name,
            'grade' => $offering->schoolGrade->name,
            'session' => $offering->academicSession->name,
            'opens_at' => $schedule->opens_at->toIso8601String(),
            'closes_at' => $schedule->closes_at->toIso8601String(),
            'duration_minutes' => (int) $schedule->duration_minutes,
            'group' => $group,
            ...$counts,
        ];
    }

    /** @return array<string, mixed> */
    private function studentRows(Request $request, int $scheduleId, CarbonImmutable $now, int $staleSeconds): array
    {
        $eligibilities = ExaminationScheduleEligibility::query()
            ->where('examination_schedule_id', $scheduleId)
            ->where('status', 'eligible')
            ->with(['studentRecord:id,first_name,last_name,registration_number', 'studentEnrollment.schoolGrade:id,name'])
            ->get();
        $attempts = ExaminationAttempt::query()
            ->where('examination_schedule_id', $scheduleId)
            ->with(['problemReports:id,examination_attempt_id,question_index,category,created_at', 'flags:id,examination_attempt_id,question_index,marked_for_review'])
            ->get()
            ->keyBy('student_record_id');
        $rows = $eligibilities->map(function (ExaminationScheduleEligibility $eligibility) use ($attempts, $now, $staleSeconds): array {
            $attempt = $attempts->get($eligibility->student_record_id);
            $student = $eligibility->studentRecord;
            $status = $this->status($attempt, $now, $staleSeconds);
            $attention = $attempt !== null && $this->requiresAttention($attempt);
            if ($attention) {
                $status = self::STATUS_ATTENTION;
            }

            return [
                'student' => trim($student->first_name.' '.$student->last_name),
                'registration_number' => (string) $student->registration_number,
                'class' => $eligibility->studentEnrollment === null ? '—' : $eligibility->studentEnrollment->schoolGrade->name,
                'status' => $status,
                'start_time' => $attempt?->started_at?->toIso8601String(),
                'last_server_contact' => $attempt?->last_activity_at?->toIso8601String(),
                'time_remaining_seconds' => $attempt !== null && $attempt->status === ExaminationAttempt::STATUS_IN_PROGRESS
                    ? max(0, $attempt->deadline_at->getTimestamp() - $now->getTimestamp())
                    : null,
                'submission_status' => $attempt?->status === ExaminationAttempt::STATUS_SUBMITTED
                    ? ($attempt->submission_reason === 'deadline' ? 'finalized_by_deadline' : 'submitted')
                    : 'not_submitted',
                'reported_problems' => $attempt?->problemReports->map(fn ($report): array => ['category' => $report->category, 'question_index' => (int) $report->question_index, 'reported_at' => $report->created_at?->toIso8601String()])->values()->all() ?? [],
            ];
        });

        $search = mb_strtolower(trim($request->string('search')->toString()));
        $status = $request->string('status')->toString();
        $rows = $rows->filter(function (array $row) use ($search, $status): bool {
            $matchesSearch = $search === '' || str_contains(mb_strtolower($row['student'].' '.$row['registration_number'].' '.$row['class']), $search);

            return $matchesSearch && ($status === '' || $row['status'] === $status);
        })->values();
        $page = max(1, $request->integer('page', 1));
        $paginator = new ConcretePaginator($rows->forPage($page, 25)->values(), $rows->count(), 25, $page, ['path' => $request->url(), 'query' => $request->query()]);

        return [
            'rows' => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(),
                'to' => $paginator->lastItem(),
                'total' => $paginator->total(),
            ],
        ];
    }

    private function status(?ExaminationAttempt $attempt, CarbonImmutable $now, int $staleSeconds): string
    {
        if ($attempt === null) {
            return self::STATUS_NOT_STARTED;
        }
        if ($attempt->status === ExaminationAttempt::STATUS_SUBMITTED) {
            return $attempt->submission_reason === 'deadline' ? self::STATUS_DEADLINE : self::STATUS_SUBMITTED;
        }

        return $attempt->last_activity_at->greaterThanOrEqualTo($now->subSeconds($staleSeconds)) ? self::STATUS_RECENT : self::STATUS_STALE;
    }

    private function requiresAttention(ExaminationAttempt $attempt): bool
    {
        return $attempt->problemReports->isNotEmpty() || $attempt->flags->contains(fn ($flag): bool => (bool) $flag->marked_for_review);
    }
}
