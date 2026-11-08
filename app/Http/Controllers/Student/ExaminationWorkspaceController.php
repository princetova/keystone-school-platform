<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationSchedule;
use App\Services\ExaminationApprovalService;
use App\Services\ExaminationAttemptService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class ExaminationWorkspaceController extends Controller
{
    public function __invoke(Request $request, ExaminationAttemptService $attempts, ExaminationApprovalService $schedules): Response
    {
        $student = $attempts->student($request->user());
        $ownedAttempts = ExaminationAttempt::query()->where('student_record_id', $student->id)->get()->keyBy('examination_schedule_id');
        foreach ($ownedAttempts as $attempt) {
            $attempts->finalizeIfExpired($attempt);
        }

        $groups = ['upcoming' => [], 'available' => [], 'in_progress' => [], 'history' => []];
        $eligibleSchedules = ExaminationSchedule::query()
            ->with(['approvedVersion:id,examination_draft_id,snapshot', 'academicOffering.subject:id,name'])
            ->whereHas('eligibilities', fn ($query) => $query->where('student_record_id', $student->id)->where('status', 'eligible'))
            ->orderBy('opens_at')->get();
        foreach ($eligibleSchedules as $schedule) {
            $state = $schedules->synchronizeState($schedule);
            $attempt = $ownedAttempts->get($schedule->id)?->fresh();
            $metadata = $schedule->approvedVersion->snapshot['metadata'];
            $item = [
                'id' => $schedule->id,
                'attempt_id' => $attempt?->id,
                'title' => $metadata['title'],
                'subject' => $schedule->academicOffering->subject->name,
                'instructions' => $schedule->instructions,
                'opens_at' => $schedule->opens_at->timezone('Africa/Lagos')->toIso8601String(),
                'closes_at' => $schedule->closes_at->timezone('Africa/Lagos')->toIso8601String(),
                'duration_minutes' => $schedule->duration_minutes,
                'status' => $attempt !== null ? $attempt->status : $state,
                'deadline_at' => $attempt?->deadline_at->timezone('Africa/Lagos')->toIso8601String(),
                'submitted_at' => $attempt?->submitted_at?->timezone('Africa/Lagos')->toIso8601String(),
                'receipt_code' => $attempt?->receipt_code,
            ];
            $group = $attempt?->status === ExaminationAttempt::STATUS_SUBMITTED ? 'history'
                : ($attempt?->status === ExaminationAttempt::STATUS_IN_PROGRESS ? 'in_progress'
                    : ($state === ExaminationSchedule::STATE_SCHEDULED ? 'upcoming'
                        : ($state === ExaminationSchedule::STATE_AVAILABLE ? 'available' : 'history')));
            $groups[$group][] = $item;
        }

        return Inertia::render('student/examinations/Index', [
            'student' => ['full_name' => trim($student->first_name.' '.$student->last_name), 'registration_number' => $student->registration_number],
            'groups' => $groups,
            'status' => $request->session()->get('status'),
        ]);
    }
}
