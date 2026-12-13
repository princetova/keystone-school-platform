<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationResultVersion;
use App\Models\ExaminationScheduleEligibility;
use App\Models\SchoolGrade;
use App\Models\Subject;
use App\Services\ExaminationResultManagementService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class ExaminationResultController extends Controller
{
    public function index(Request $request, ExaminationResultManagementService $service): Response
    {
        $baseQuery = $this->attemptQuery($request);
        $allAttempts = (clone $baseQuery)->with(['resultVersions', 'markingRun.objectiveMarks', 'theoryMarks', 'approvedVersion:id,snapshot,content_hash', 'schedule.academicOffering.academicSession:id,name', 'schedule.academicOffering.schoolGrade:id,name', 'schedule.academicOffering.subject:id,name', 'studentRecord:id,first_name,last_name,registration_number'])->get();
        $allRows = $allAttempts->map(fn (ExaminationAttempt $attempt): array => $this->resultRow($attempt, $service));
        $paginator = $baseQuery
            ->with([
                'schedule.academicOffering.academicSession:id,name',
                'schedule.academicOffering.schoolGrade:id,name',
                'schedule.academicOffering.subject:id,name',
                'approvedVersion:id,snapshot,content_hash',
                'markingRun.objectiveMarks',
                'theoryMarks',
                'paperTheoryAssessment',
                'studentRecord:id,first_name,last_name,registration_number',
                'resultVersions',
                'paperTheoryAssessment',
            ])
            ->latest('submitted_at')
            ->paginate(25)
            ->withQueryString();
        $attempts = $paginator->getCollection();

        $rows = $attempts->map(function (ExaminationAttempt $attempt) use ($service): array {
            return $this->resultRow($attempt, $service);
        })->filter(function (array $row) use ($request): bool {
            return $request->filled('status') ? $row['status'] === $request->string('status')->toString() : true;
        })->values();

        $summaryRows = $request->filled('status')
            ? $allRows->filter(fn (array $row): bool => $row['status'] === $request->string('status')->toString())
            : $allRows;
        $scheduleIds = $allAttempts->pluck('examination_schedule_id')->unique()->values();

        return Inertia::render('admin/Results', [
            'results' => $rows,
            'pagination' => [
                'current_page' => $paginator->currentPage(), 'last_page' => $paginator->lastPage(),
                'from' => $paginator->firstItem(), 'to' => $paginator->lastItem(), 'total' => $paginator->total(),
            ],
            'summary' => [
                'eligible' => ExaminationScheduleEligibility::query()->whereIn('examination_schedule_id', $scheduleIds)->distinct('student_record_id')->count('student_record_id'),
                'submitted' => $summaryRows->count(),
                'completed' => $summaryRows->whereIn('status', [ExaminationResultVersion::STATUS_AWAITING_ADMIN_REVIEW, ExaminationResultVersion::STATUS_APPROVED, ExaminationResultVersion::STATUS_PUBLISHED])->count(),
                'pending' => $summaryRows->whereIn('status', [ExaminationResultVersion::STATUS_MARKING_IN_PROGRESS, ExaminationResultVersion::STATUS_MARKING_COMPLETE])->count(),
                'exceptions' => $summaryRows->where('status', ExaminationResultVersion::STATUS_EXCEPTION)->count(),
                'awaiting_review' => $summaryRows->where('status', ExaminationResultVersion::STATUS_AWAITING_ADMIN_REVIEW)->count(),
                'approved' => $summaryRows->where('status', ExaminationResultVersion::STATUS_APPROVED)->count(),
                'published' => $summaryRows->where('status', ExaminationResultVersion::STATUS_PUBLISHED)->count(),
            ],
            'filters' => ['status' => $request->string('status')->toString(), 'session' => $request->integer('session') ?: null, 'grade' => $request->integer('grade') ?: null, 'subject' => $request->integer('subject') ?: null, 'examination' => $request->integer('examination') ?: null],
            'filter_options' => [
                'sessions' => AcademicSession::query()->orderByDesc('starts_on')->get(['id', 'name']),
                'grades' => SchoolGrade::query()->orderBy('sort_order')->get(['id', 'name']),
                'subjects' => Subject::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
            ],
            'capabilities' => [
                'can_approve' => (bool) $request->user()->can_approve_examination_results,
                'can_publish' => (bool) $request->user()->can_publish_examination_results,
            ],
            'status' => $request->session()->get('status'),
        ]);
    }

    /** @return Builder<ExaminationAttempt> */
    private function attemptQuery(Request $request)
    {
        return ExaminationAttempt::query()
            ->where('status', ExaminationAttempt::STATUS_SUBMITTED)
            ->when($request->integer('session'), fn ($query, int $id) => $query->whereHas('schedule.academicOffering', fn ($offering) => $offering->where('academic_session_id', $id)))
            ->when($request->integer('grade'), fn ($query, int $id) => $query->whereHas('schedule.academicOffering', fn ($offering) => $offering->where('school_grade_id', $id)))
            ->when($request->integer('subject'), fn ($query, int $id) => $query->whereHas('schedule.academicOffering', fn ($offering) => $offering->where('subject_id', $id)))
            ->when($request->integer('examination'), fn ($query, int $id) => $query->where('examination_schedule_id', $id));
    }

    /** @return array<string,mixed> */
    private function resultRow(ExaminationAttempt $attempt, ExaminationResultManagementService $service): array
    {
        $version = $service->ensureVersion($attempt);
        $readiness = $version === null ? $service->readiness($attempt) : null;

        return [
            'attempt_id' => $attempt->id,
            'result_id' => $version?->id,
            'status' => $version === null ? ($readiness['status'] ?? ExaminationResultVersion::STATUS_MARKING_IN_PROGRESS) : $version->status,
            'response_mode' => ($attempt->approvedVersion->snapshot['metadata']['response_mode'] ?? 'digital'),
            'paper_theory_status' => $attempt->paperTheoryAssessment?->status,
            'sections' => $version?->snapshotData()['sections'] ?? null,
            'issues' => $version === null ? ($readiness['issues'] ?? []) : [],
            'student' => trim($attempt->studentRecord->first_name.' '.$attempt->studentRecord->last_name),
            'registration_number' => $attempt->studentRecord->registration_number,
            'title' => $attempt->approvedVersion->snapshot['metadata']['title'] ?? 'Examination result',
            'subject' => $attempt->schedule->academicOffering->subject->name,
            'grade' => $attempt->schedule->academicOffering->schoolGrade->name,
            'session' => $attempt->schedule->academicOffering->academicSession->name,
            'submitted_at' => $attempt->submitted_at?->timezone('Africa/Lagos')->toIso8601String(),
            'total_obtained' => $version?->total_obtained,
            'total_maximum' => $version?->total_maximum,
            'percentage' => $version?->percentage,
        ];
    }

    public function show(Request $request, ExaminationResultVersion $result): Response
    {
        Gate::forUser($request->user())->authorize('viewAdmin', $result);
        $result->load(['events.actor:id,name', 'studentRecord:id,first_name,last_name,registration_number', 'schedule.academicOffering.academicSession:id,name', 'schedule.academicOffering.schoolGrade:id,name', 'schedule.academicOffering.subject:id,name']);

        return Inertia::render('admin/Result', [
            'result' => [
                'id' => $result->id,
                'version_number' => $result->version_number,
                'status' => $result->status,
                'response_mode' => $result->snapshotData()['metadata']['response_mode'] ?? 'digital',
                'student' => trim($result->studentRecord->first_name.' '.$result->studentRecord->last_name),
                'registration_number' => $result->studentRecord->registration_number,
                'metadata' => $result->snapshotData()['metadata'] ?? [],
                'sections' => $result->snapshotData()['sections'] ?? [],
                'totals' => ['obtained' => $result->total_obtained, 'maximum' => $result->total_maximum, 'percentage' => $result->percentage],
                'questions' => $result->snapshotData()['questions'] ?? [],
                'reason' => $result->decision_reason,
                'events' => $result->events->map(fn ($event): array => [
                    'type' => $event->event_type, 'from' => $event->from_status, 'to' => $event->to_status,
                    'actor' => $event->actor_user_id === null ? 'System' : $event->actor->name, 'created_at' => $event->created_at->timezone('Africa/Lagos')->toIso8601String(),
                    'context' => $event->context,
                ])->values(),
            ],
            'capabilities' => [
                'can_approve' => (bool) $request->user()->can_approve_examination_results,
                'can_publish' => (bool) $request->user()->can_publish_examination_results,
            ],
            'status' => $request->session()->get('status'),
        ]);
    }

    public function approve(Request $request, ExaminationResultVersion $result, ExaminationResultManagementService $service): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('approve', $result);
        $service->transition($result, ExaminationResultVersion::STATUS_APPROVED, $request->user());

        return back()->with('status', 'Result approved for publication.');
    }

    public function publish(Request $request, ExaminationResultVersion $result, ExaminationResultManagementService $service): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('publish', $result);
        $service->transition($result, ExaminationResultVersion::STATUS_PUBLISHED, $request->user());

        return back()->with('status', 'Result published to the authorized student and guardian views.');
    }

    public function returnForCorrection(Request $request, ExaminationResultVersion $result, ExaminationResultManagementService $service): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('approve', $result);
        $data = $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $service->transition($result, ExaminationResultVersion::STATUS_RETURNED, $request->user(), $data['reason']);

        return back()->with('status', 'Result returned with an audited reason. Original marks remain unchanged.');
    }

    public function withhold(Request $request, ExaminationResultVersion $result, ExaminationResultManagementService $service): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('approve', $result);
        $data = $request->validate(['reason' => ['required', 'string', 'max:2000']]);
        $service->transition($result, ExaminationResultVersion::STATUS_WITHHELD, $request->user(), $data['reason']);

        return back()->with('status', 'Result withheld and excluded from student and guardian views.');
    }
}
