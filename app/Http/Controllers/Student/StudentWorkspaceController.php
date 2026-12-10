<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\AssignmentEligibility;
use App\Models\ExaminationSchedule;
use App\Services\ExaminationApprovalService;
use App\Services\StudentAcademicWorkspaceService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class StudentWorkspaceController extends Controller
{
    public function __invoke(Request $request, StudentAcademicWorkspaceService $workspace): Response
    {
        $context = $workspace->resolve($request->user());
        $record = $context['record'];
        $currentEnrollment = $context['enrollment'];
        $subjects = $workspace->subjectSummaries($workspace->offerings($currentEnrollment));
        $assignmentCount = $currentEnrollment === null ? null : AssignmentEligibility::query()
            ->where('student_record_id', $record->id)
            ->whereHas('assignment', fn ($query) => $query->where('state', Assignment::STATE_PUBLISHED))
            ->count();

        $upcomingExaminations = collect();
        if ($currentEnrollment !== null) {
            $scheduleService = app(ExaminationApprovalService::class);
            $schedules = ExaminationSchedule::query()
                ->with(['approvedVersion:id,examination_draft_id,snapshot', 'academicOffering.subject:id,name'])
                ->whereHas('academicOffering', fn ($query) => $query
                    ->where('academic_session_id', $currentEnrollment->academic_session_id)
                    ->where('school_grade_id', $currentEnrollment->school_grade_id))
                ->where('closes_at', '>', now())->orderBy('opens_at')->get();
            foreach ($schedules as $schedule) {
                if (now()->lt($schedule->opens_at)) {
                    $scheduleService->refreshEligibility($schedule);
                }
                if (! $schedule->eligibilities()->where('student_record_id', $record->id)->where('status', 'eligible')->exists()) {
                    continue;
                }
                $state = $scheduleService->synchronizeState($schedule);
                $metadata = $schedule->approvedVersion->snapshot['metadata'];
                $upcomingExaminations->push([
                    'id' => $schedule->id,
                    'subject' => $schedule->academicOffering->subject->name,
                    'title' => $metadata['title'],
                    'opens_at' => $schedule->opens_at->timezone('Africa/Lagos')->toIso8601String(),
                    'closes_at' => $schedule->closes_at->timezone('Africa/Lagos')->toIso8601String(),
                    'duration_minutes' => $schedule->duration_minutes,
                    'status' => $state,
                ]);
            }
        }

        return Inertia::render('student/Dashboard', [
            'student' => $workspace->identity($record),
            'academic_context' => $workspace->academicContext($currentEnrollment),
            'academic_overview' => [
                'subjects' => [
                    'status' => $subjects->isEmpty() ? 'not_connected' : 'available',
                    'count' => $subjects->isEmpty() ? null : $subjects->count(),
                ],
                'assignments' => [
                    'status' => $currentEnrollment === null ? 'not_connected' : 'available',
                    'count' => $assignmentCount,
                ],
                'activities' => [
                    'status' => 'not_connected',
                    'count' => null,
                ],
            ],
            'subjects' => $subjects,
            'upcoming_examinations' => $upcomingExaminations,
            'availability' => [
                'timetable' => 'not_available',
                'learning_materials' => 'not_available',
            ],
            'status' => $request->session()->get('status'),
        ]);
    }
}
