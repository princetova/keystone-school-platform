<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Assignments\SaveSubmissionDraftRequest;
use App\Http\Requests\Assignments\StoreSubmissionAttachmentRequest;
use App\Models\Assignment;
use App\Models\AssignmentEligibility;
use App\Models\AssignmentMaterial;
use App\Models\AssignmentSubmission;
use App\Models\AssignmentSubmissionAttachment;
use App\Services\AssignmentWorkflowService;
use App\Services\StudentAcademicWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class AssignmentController extends Controller
{
    public function index(Request $request, AssignmentWorkflowService $workflow, StudentAcademicWorkspaceService $academics): Response
    {
        $context = $academics->resolve($request->user());
        $student = $workflow->student($request->user());
        $items = $workflow->studentAssignments($student);

        return Inertia::render('student/Assignments', [
            'status' => $request->session()->get('status'),
            'student' => $academics->identity($context['record']),
            'academic_context' => $academics->academicContext($context['enrollment']),
            'assignments' => $items->map(fn (AssignmentEligibility $eligibility): array => $this->summary($eligibility))->values(),
        ]);
    }

    public function show(Request $request, Assignment $assignment, AssignmentWorkflowService $workflow, StudentAcademicWorkspaceService $academics): Response
    {
        $context = $academics->resolve($request->user());
        $student = $workflow->student($request->user());
        Gate::authorize('viewAsStudent', $assignment);
        $eligibility = $workflow->eligibility($student, $assignment);
        $assignment->load([
            'academicOffering.academicSession:id,name',
            'academicOffering.schoolGrade:id,name,code',
            'academicOffering.subject:id,name,code',
            'teacherRecord:id,first_name,last_name',
            'materials:id,assignment_id,original_name,size_bytes',
        ]);
        $submission = AssignmentSubmission::query()
            ->with('attachments')
            ->where('assignment_eligibility_id', $eligibility->id)
            ->first();
        $released = $submission?->feedback_released_at !== null;

        return Inertia::render('student/AssignmentDetails', [
            'status' => $request->session()->get('status'),
            'student' => $academics->identity($context['record']),
            'academic_context' => $academics->academicContext($context['enrollment']),
            'assignment' => [
                ...$this->summary($eligibility->setRelation('assignment', $assignment)),
                'instructions' => $assignment->instructions,
                'maximum_marks' => (float) $assignment->maximum_marks,
                'teacher' => trim($assignment->teacherRecord->first_name.' '.$assignment->teacherRecord->last_name),
                'can_edit' => $assignment->due_at->isFuture() && ($submission === null || $submission->status === AssignmentSubmission::STATUS_DRAFT),
                'materials' => $assignment->materials->map(fn (AssignmentMaterial $material): array => [
                    'id' => $material->id,
                    'name' => $material->original_name,
                    'size_bytes' => $material->size_bytes,
                    'download_url' => route('student.assignments.materials.download', [$assignment, $material]),
                ])->values(),
            ],
            'submission' => $submission === null ? null : [
                'id' => $submission->id,
                'status' => $this->status($assignment, $submission),
                'typed_response' => $submission->typed_response,
                'submitted_at' => $submission->submitted_at?->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->toIso8601String(),
                'attachments' => $submission->attachments->map(fn (AssignmentSubmissionAttachment $attachment): array => [
                    'id' => $attachment->id,
                    'name' => $attachment->original_name,
                    'size_bytes' => $attachment->size_bytes,
                    'download_url' => route('student.assignments.attachments.download', [$assignment, $attachment]),
                ])->values(),
                'feedback' => $released ? $submission->feedback : null,
                'awarded_marks' => $released && $submission->awarded_marks !== null ? (float) $submission->awarded_marks : null,
                'feedback_released_at' => $released ? $submission->feedback_released_at->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->toIso8601String() : null,
            ],
        ]);
    }

    public function saveDraft(SaveSubmissionDraftRequest $request, Assignment $assignment, AssignmentWorkflowService $workflow): RedirectResponse
    {
        $student = $workflow->student($request->user());
        $workflow->saveDraft($assignment, $student, $request->user(), $request->validated('typed_response'));

        return back()->with('status', 'Draft saved securely.');
    }

    public function storeAttachment(StoreSubmissionAttachmentRequest $request, Assignment $assignment, AssignmentWorkflowService $workflow): RedirectResponse
    {
        $student = $workflow->student($request->user());
        $workflow->addSubmissionAttachment($assignment, $student, $request->user(), $request->file('attachment'));

        return back()->with('status', 'Attachment added to your draft.');
    }

    public function destroyAttachment(Request $request, Assignment $assignment, AssignmentSubmissionAttachment $attachment, AssignmentWorkflowService $workflow): RedirectResponse
    {
        $student = $workflow->student($request->user());
        $workflow->removeSubmissionAttachment($assignment, $attachment, $student, $request->user());

        return back()->with('status', 'Attachment removed from your draft.');
    }

    public function submit(Request $request, Assignment $assignment, AssignmentWorkflowService $workflow): RedirectResponse
    {
        $student = $workflow->student($request->user());
        $workflow->submit($assignment, $student, $request->user());

        return back()->with('status', 'Your assignment was received by the Keystone server. Submitted work is now locked.');
    }

    public function downloadMaterial(Request $request, Assignment $assignment, AssignmentMaterial $material, AssignmentWorkflowService $workflow): StreamedResponse
    {
        $student = $workflow->student($request->user());
        Gate::authorize('viewAsStudent', $assignment);
        $workflow->eligibility($student, $assignment);
        abort_unless($material->assignment_id === $assignment->id, 404);

        return Storage::disk('local')->download($material->stored_path, $material->original_name);
    }

    public function downloadAttachment(Request $request, Assignment $assignment, AssignmentSubmissionAttachment $attachment, AssignmentWorkflowService $workflow): StreamedResponse
    {
        $student = $workflow->student($request->user());
        $submission = $attachment->submission;
        abort_unless($submission->assignment_id === $assignment->id && $submission->student_record_id === $student->id, 404);
        Gate::authorize('view', $submission);

        return Storage::disk('local')->download($attachment->stored_path, $attachment->original_name);
    }

    /** @return array<string, mixed> */
    private function summary(AssignmentEligibility $eligibility): array
    {
        $assignment = $eligibility->assignment;
        $submission = $eligibility->submission;

        return [
            'id' => $assignment->id,
            'title' => $assignment->title,
            'subject' => $assignment->academicOffering->subject->name,
            'grade' => $assignment->academicOffering->schoolGrade->name,
            'session' => $assignment->academicOffering->academicSession->name,
            'term' => $assignment->term,
            'due_at' => $assignment->due_at->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->toIso8601String(),
            'published_at' => $assignment->published_at?->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->toIso8601String(),
            'status' => $this->status($assignment, $submission),
        ];
    }

    private function status(Assignment $assignment, ?AssignmentSubmission $submission): string
    {
        if ($submission !== null && $submission->status !== AssignmentSubmission::STATUS_DRAFT) {
            return $submission->status;
        }
        if ($assignment->due_at->isPast()) {
            return 'overdue';
        }

        return $submission === null ? 'not_submitted' : AssignmentSubmission::STATUS_DRAFT;
    }
}
