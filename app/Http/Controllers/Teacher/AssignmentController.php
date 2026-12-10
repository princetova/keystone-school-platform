<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\Assignments\ReviewSubmissionRequest;
use App\Http\Requests\Assignments\StoreAssignmentMaterialRequest;
use App\Http\Requests\Assignments\StoreAssignmentRequest;
use App\Http\Requests\Assignments\UpdateAssignmentRequest;
use App\Models\Assignment;
use App\Models\AssignmentMaterial;
use App\Models\AssignmentSubmission;
use App\Models\AssignmentSubmissionAttachment;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Services\AssignmentWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class AssignmentController extends Controller
{
    public function index(Request $request, AssignmentWorkflowService $workflow): Response
    {
        $teacher = $workflow->activeTeacher($request->user());
        $scopes = $workflow->teacherScopes($teacher);
        $assignments = $workflow->teacherAssignments($teacher);

        return Inertia::render('teacher/assignments/Index', [
            'status' => $request->session()->get('status'),
            'teacher' => $this->teacherIdentity($teacher),
            'scopes' => $scopes->map(fn (TeachingAssignment $scope): array => [
                'id' => $scope->id,
                'label' => $scope->academicOffering->subject->name.' · '.$scope->academicOffering->schoolGrade->name,
                'subject' => $scope->academicOffering->subject->name,
                'grade' => $scope->academicOffering->schoolGrade->name,
                'session' => $scope->academicOffering->academicSession->name,
            ])->values(),
            'assignments' => $assignments->map(fn (Assignment $assignment): array => $this->assignmentSummary($assignment))->values(),
        ]);
    }

    public function store(StoreAssignmentRequest $request, AssignmentWorkflowService $workflow): RedirectResponse
    {
        $teacher = $workflow->activeTeacher($request->user());
        $assignment = $workflow->createDraft($teacher, $request->user(), $request->validated());

        return to_route('teacher.assignments.show', $assignment)->with('status', 'Assignment draft created.');
    }

    public function show(Request $request, Assignment $assignment, AssignmentWorkflowService $workflow): Response
    {
        $teacher = $workflow->activeTeacher($request->user());
        Gate::authorize('manage', $assignment);
        $assignment->load([
            'academicOffering.academicSession:id,name',
            'academicOffering.schoolGrade:id,name,code',
            'academicOffering.subject:id,name,code',
            'materials:id,assignment_id,original_name,size_bytes,created_at',
            'submissions.studentRecord:id,first_name,last_name,registration_number',
            'submissions.attachments:id,assignment_submission_id,original_name,size_bytes',
        ])->loadCount('eligibilities');

        return Inertia::render('teacher/assignments/Show', [
            'status' => $request->session()->get('status'),
            'teacher' => $this->teacherIdentity($teacher),
            'assignment' => [
                ...$this->assignmentSummary($assignment),
                'term' => $assignment->term,
                'instructions' => $assignment->instructions,
                'maximum_marks' => (float) $assignment->maximum_marks,
                'due_at_input' => $assignment->due_at->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->format('Y-m-d\TH:i'),
                'materials' => $assignment->materials->map(fn (AssignmentMaterial $material): array => [
                    'id' => $material->id,
                    'name' => $material->original_name,
                    'size_bytes' => $material->size_bytes,
                    'download_url' => route('teacher.assignments.materials.download', [$assignment, $material]),
                ])->values(),
                'submissions' => $assignment->submissions->sortByDesc('submitted_at')->map(fn (AssignmentSubmission $submission): array => [
                    'id' => $submission->id,
                    'student_name' => trim($submission->studentRecord->first_name.' '.$submission->studentRecord->last_name),
                    'registration_number' => $submission->studentRecord->registration_number,
                    'status' => $submission->status,
                    'submitted_at' => $submission->submitted_at?->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->toIso8601String(),
                    'attachment_count' => $submission->attachments->count(),
                    'awarded_marks' => $submission->awarded_marks === null ? null : (float) $submission->awarded_marks,
                ])->values(),
            ],
        ]);
    }

    public function update(UpdateAssignmentRequest $request, Assignment $assignment, AssignmentWorkflowService $workflow): RedirectResponse
    {
        $workflow->activeTeacher($request->user());
        $workflow->updateDraft($assignment, $request->user(), $request->validated());

        return back()->with('status', 'Assignment draft saved.');
    }

    public function publish(Request $request, Assignment $assignment, AssignmentWorkflowService $workflow): RedirectResponse
    {
        $workflow->activeTeacher($request->user());
        $workflow->publish($assignment, $request->user());

        return back()->with('status', 'Assignment published to eligible students.');
    }

    public function storeMaterial(StoreAssignmentMaterialRequest $request, Assignment $assignment, AssignmentWorkflowService $workflow): RedirectResponse
    {
        $workflow->activeTeacher($request->user());
        $workflow->addMaterial($assignment, $request->user(), $request->file('material'));

        return back()->with('status', 'Learning material attached.');
    }

    public function destroyMaterial(Request $request, Assignment $assignment, AssignmentMaterial $material, AssignmentWorkflowService $workflow): RedirectResponse
    {
        $workflow->activeTeacher($request->user());
        $workflow->removeMaterial($assignment, $material, $request->user());

        return back()->with('status', 'Learning material removed.');
    }

    public function downloadMaterial(Request $request, Assignment $assignment, AssignmentMaterial $material, AssignmentWorkflowService $workflow): StreamedResponse
    {
        $workflow->activeTeacher($request->user());
        Gate::authorize('manage', $assignment);
        abort_unless($material->assignment_id === $assignment->id, 404);

        return Storage::disk('local')->download($material->stored_path, $material->original_name);
    }

    public function submission(Request $request, Assignment $assignment, AssignmentSubmission $submission, AssignmentWorkflowService $workflow): Response
    {
        $teacher = $workflow->activeTeacher($request->user());
        abort_unless($submission->assignment_id === $assignment->id, 404);
        Gate::authorize('review', $submission);
        $submission->load(['studentRecord:id,first_name,last_name,registration_number', 'attachments']);
        $assignment->load('academicOffering.subject:id,name');

        return Inertia::render('teacher/assignments/SubmissionReview', [
            'status' => $request->session()->get('status'),
            'teacher' => $this->teacherIdentity($teacher),
            'assignment' => [
                'id' => $assignment->id,
                'title' => $assignment->title,
                'subject' => $assignment->academicOffering->subject->name,
                'maximum_marks' => (float) $assignment->maximum_marks,
            ],
            'submission' => [
                'id' => $submission->id,
                'student_name' => trim($submission->studentRecord->first_name.' '.$submission->studentRecord->last_name),
                'registration_number' => $submission->studentRecord->registration_number,
                'status' => $submission->status,
                'typed_response' => $submission->typed_response,
                'submitted_at' => $submission->submitted_at?->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->toIso8601String(),
                'feedback' => $submission->feedback,
                'awarded_marks' => $submission->awarded_marks === null ? null : (float) $submission->awarded_marks,
                'feedback_released_at' => $submission->feedback_released_at?->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->toIso8601String(),
                'attachments' => $submission->attachments->map(fn (AssignmentSubmissionAttachment $attachment): array => [
                    'id' => $attachment->id,
                    'name' => $attachment->original_name,
                    'size_bytes' => $attachment->size_bytes,
                    'download_url' => route('teacher.assignments.submissions.attachments.download', [$assignment, $submission, $attachment]),
                ])->values(),
            ],
        ]);
    }

    public function review(ReviewSubmissionRequest $request, Assignment $assignment, AssignmentSubmission $submission, AssignmentWorkflowService $workflow): RedirectResponse
    {
        abort_unless($submission->assignment_id === $assignment->id, 404);
        $workflow->activeTeacher($request->user());
        $workflow->saveReview($submission, $request->user(), $request->validated());

        return back()->with('status', 'Draft feedback saved. It is not visible to the student yet.');
    }

    public function release(Request $request, Assignment $assignment, AssignmentSubmission $submission, AssignmentWorkflowService $workflow): RedirectResponse
    {
        abort_unless($submission->assignment_id === $assignment->id, 404);
        $workflow->activeTeacher($request->user());
        $workflow->releaseReview($submission, $request->user());

        return back()->with('status', 'Feedback and marks released to the student.');
    }

    public function downloadSubmissionAttachment(Request $request, Assignment $assignment, AssignmentSubmission $submission, AssignmentSubmissionAttachment $attachment, AssignmentWorkflowService $workflow): StreamedResponse
    {
        $workflow->activeTeacher($request->user());
        abort_unless($submission->assignment_id === $assignment->id && $attachment->assignment_submission_id === $submission->id, 404);
        Gate::authorize('review', $submission);

        return Storage::disk('local')->download($attachment->stored_path, $attachment->original_name);
    }

    /** @return array<string, mixed> */
    private function assignmentSummary(Assignment $assignment): array
    {
        return [
            'id' => $assignment->id,
            'title' => $assignment->title,
            'state' => $assignment->state,
            'term' => $assignment->term,
            'subject' => $assignment->academicOffering->subject->name,
            'grade' => $assignment->academicOffering->schoolGrade->name,
            'session' => $assignment->academicOffering->academicSession->name,
            'due_at' => $assignment->due_at->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->toIso8601String(),
            'published_at' => $assignment->published_at?->timezone(AssignmentWorkflowService::SCHOOL_TIMEZONE)->toIso8601String(),
            'eligible_count' => (int) ($assignment->eligibilities_count ?? 0),
            'submission_count' => (int) ($assignment->submissions_count ?? $assignment->submissions->count()),
        ];
    }

    /** @return array{first_name: string, full_name: string, email: string} */
    private function teacherIdentity(TeacherRecord $teacher): array
    {
        return [
            'first_name' => $teacher->first_name,
            'full_name' => trim($teacher->first_name.' '.$teacher->last_name),
            'email' => $teacher->email,
        ];
    }
}
