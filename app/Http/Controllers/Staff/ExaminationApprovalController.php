<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ExaminationDraft;
use App\Models\ExaminationReviewEvent;
use App\Services\ExaminationApprovalService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

final class ExaminationApprovalController extends Controller
{
    public function index(Request $request): Response
    {
        $papers = ExaminationDraft::query()->with(['teacherRecord:id,first_name,last_name', 'academicOffering.academicSession:id,name', 'academicOffering.schoolGrade:id,name', 'academicOffering.subject:id,name', 'questions.options'])
            ->whereIn('state', [ExaminationDraft::STATE_SUBMITTED, ExaminationDraft::STATE_APPROVED, ExaminationDraft::STATE_SCHEDULED, ExaminationDraft::STATE_RETURNED, ExaminationDraft::STATE_REJECTED])
            ->latest('submitted_at')->get();

        $events = ExaminationReviewEvent::query()->whereIn('examination_draft_id', $papers->pluck('id'))->latest('created_at')->get()->groupBy('examination_draft_id');

        return Inertia::render('staff/examinations/Index', [
            'status' => $request->session()->get('status'),
            'papers' => $papers->map(fn (ExaminationDraft $paper) => [
                'id' => $paper->id, 'title' => $paper->title, 'type' => $paper->examination_type, 'response_mode' => $paper->response_mode ?? 'digital', 'state' => $paper->state,
                'duration_minutes' => $paper->duration_minutes, 'revision_number' => $paper->revision_number,
                'expected_total_marks' => $paper->expected_total_marks, 'submitted_at' => $paper->submitted_at?->toIso8601String(),
                'teacher' => trim($paper->teacherRecord->first_name.' '.$paper->teacherRecord->last_name),
                'session' => $paper->academicOffering->academicSession->name, 'grade' => $paper->academicOffering->schoolGrade->name,
                'subject' => $paper->academicOffering->subject->name,
                'questions' => $paper->questions->map(fn ($question) => $question->only(['id', 'question_type', 'sequence', 'number_label', 'prompt', 'marks', 'correct_option_key', 'import_warning']) + ['options' => $question->options->map->only(['option_key', 'content'])->values()])->values(),
                'events' => ($events->get($paper->id) ?? collect())->map(fn ($event) => ['action' => $event->action, 'reason' => $event->reason, 'from_state' => $event->from_state, 'to_state' => $event->to_state, 'created_at' => $event->created_at->toIso8601String()])->values(),
            ])->values(),
        ]);
    }

    public function decide(Request $request, ExaminationDraft $examination, ExaminationApprovalService $service): RedirectResponse
    {
        $data = $request->validate(['decision' => ['required', Rule::in(['approve', 'return', 'reject'])], 'reason' => ['nullable', 'string', 'max:2000']]);
        $service->decide($request->user(), $examination, (string) $data['decision'], $data['reason'] ?? null);

        return back()->with('status', 'Examination review decision recorded.');
    }

    public function schedule(Request $request, ExaminationDraft $examination, ExaminationApprovalService $service): RedirectResponse
    {
        $data = $request->validate(['opens_at' => ['required', 'date'], 'closes_at' => ['required', 'date'], 'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'], 'instructions' => ['nullable', 'string', 'max:3000']]);
        $service->schedule($request->user(), $examination, $data);

        return back()->with('status', 'Approved examination scheduled. Student access remains time-gated.');
    }
}
