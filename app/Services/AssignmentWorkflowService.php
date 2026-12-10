<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\AssignmentEligibility;
use App\Models\AssignmentEvent;
use App\Models\AssignmentMaterial;
use App\Models\AssignmentSubmission;
use App\Models\AssignmentSubmissionAttachment;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

final class AssignmentWorkflowService
{
    public const SCHOOL_TIMEZONE = 'Africa/Lagos';

    public function activeTeacher(User $user): TeacherRecord
    {
        $teacher = TeacherRecord::query()
            ->where('user_id', $user->id)
            ->whereNotNull('activated_at')
            ->whereNull('deactivated_at')
            ->first();

        abort_if($teacher === null, 403, 'This workspace requires an active school-authorized teacher account.');
        Gate::forUser($user)->authorize('view', $teacher);

        return $teacher;
    }

    /** @return Collection<int, TeachingAssignment> */
    public function teacherScopes(TeacherRecord $teacher): Collection
    {
        return TeachingAssignment::query()
            ->with([
                'academicOffering.academicSession:id,name,current_marker',
                'academicOffering.schoolGrade:id,name,code',
                'academicOffering.subject:id,name,code',
            ])
            ->where('teacher_record_id', $teacher->id)
            ->where('status', TeachingAssignment::STATUS_ASSIGNED)
            ->where('current_marker', 1)
            ->whereHas('academicOffering.academicSession', fn ($query) => $query->where('current_marker', 1))
            ->get();
    }

    /** @return Collection<int, Assignment> */
    public function teacherAssignments(TeacherRecord $teacher): Collection
    {
        return Assignment::query()
            ->with([
                'academicOffering.academicSession:id,name',
                'academicOffering.schoolGrade:id,name,code',
                'academicOffering.subject:id,name,code',
            ])
            ->withCount(['eligibilities', 'submissions'])
            ->where('teacher_record_id', $teacher->id)
            ->latest()
            ->get();
    }

    /** @param array<string, mixed> $data */
    public function createDraft(TeacherRecord $teacher, User $actor, array $data): Assignment
    {
        $scope = TeachingAssignment::query()
            ->whereKey($data['teaching_assignment_id'])
            ->where('teacher_record_id', $teacher->id)
            ->where('status', TeachingAssignment::STATUS_ASSIGNED)
            ->where('current_marker', 1)
            ->whereHas('academicOffering.academicSession', fn ($query) => $query->where('current_marker', 1))
            ->first();

        if ($scope === null) {
            throw ValidationException::withMessages([
                'teaching_assignment_id' => 'Select one of your active current-session teaching assignments.',
            ]);
        }

        return DB::transaction(function () use ($teacher, $actor, $data, $scope): Assignment {
            $assignment = Assignment::query()->create([
                'teaching_assignment_id' => $scope->id,
                'academic_offering_id' => $scope->academic_offering_id,
                'teacher_record_id' => $teacher->id,
                'term' => trim((string) $data['term']),
                'title' => trim((string) $data['title']),
                'instructions' => trim((string) $data['instructions']),
                'maximum_marks' => $data['maximum_marks'],
                'due_at' => $this->toUtc((string) $data['due_at']),
                'state' => Assignment::STATE_DRAFT,
                'created_by_user_id' => $actor->id,
                'updated_by_user_id' => $actor->id,
            ]);
            $this->event($assignment, null, null, $actor, 'assignment_created');

            return $assignment;
        });
    }

    /** @param array<string, mixed> $data */
    public function updateDraft(Assignment $assignment, User $actor, array $data): Assignment
    {
        Gate::forUser($actor)->authorize('manage', $assignment);
        $this->requireDraft($assignment);

        $assignment->update([
            'term' => trim((string) $data['term']),
            'title' => trim((string) $data['title']),
            'instructions' => trim((string) $data['instructions']),
            'maximum_marks' => $data['maximum_marks'],
            'due_at' => $this->toUtc((string) $data['due_at']),
            'updated_by_user_id' => $actor->id,
        ]);
        $this->event($assignment, null, null, $actor, 'assignment_updated');

        return $assignment->refresh();
    }

    public function publish(Assignment $assignment, User $actor): Assignment
    {
        Gate::forUser($actor)->authorize('manage', $assignment);

        return DB::transaction(function () use ($assignment, $actor): Assignment {
            $locked = Assignment::query()->whereKey($assignment->id)->lockForUpdate()->firstOrFail();
            $this->requireDraft($locked);

            if ($locked->due_at->isPast()) {
                throw ValidationException::withMessages(['due_at' => 'The deadline must still be in the future before publication.']);
            }

            $enrollments = StudentEnrollment::query()
                ->where('academic_session_id', $locked->academicOffering()->value('academic_session_id'))
                ->where('school_grade_id', $locked->academicOffering()->value('school_grade_id'))
                ->where('status', StudentEnrollment::STATUS_ENROLLED)
                ->where('current_marker', 1)
                ->lockForUpdate()
                ->get(['id', 'student_record_id']);

            foreach ($enrollments as $enrollment) {
                AssignmentEligibility::query()->firstOrCreate([
                    'assignment_id' => $locked->id,
                    'student_record_id' => $enrollment->student_record_id,
                ], [
                    'student_enrollment_id' => $enrollment->id,
                    'created_at' => now(),
                ]);
            }

            $locked->update([
                'state' => Assignment::STATE_PUBLISHED,
                'published_at' => now(),
                'updated_by_user_id' => $actor->id,
            ]);
            $this->event($locked, null, null, $actor, 'assignment_published', [
                'eligible_students' => $enrollments->count(),
            ]);

            return $locked->refresh();
        }, attempts: 5);
    }

    public function addMaterial(Assignment $assignment, User $actor, UploadedFile $file): AssignmentMaterial
    {
        Gate::forUser($actor)->authorize('manage', $assignment);
        $this->requireDraft($assignment);
        $path = $file->store("assignments/{$assignment->id}/materials", 'local');
        if ($path === false) {
            throw new \RuntimeException('The assignment material could not be stored.');
        }

        try {
            $material = AssignmentMaterial::query()->create([
                'assignment_id' => $assignment->id,
                'uploaded_by_user_id' => $actor->id,
                'original_name' => $file->getClientOriginalName(),
                'stored_path' => $path,
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                'size_bytes' => $file->getSize(),
            ]);
            $this->event($assignment, null, null, $actor, 'material_added', ['material_id' => $material->id]);

            return $material;
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }
    }

    public function removeMaterial(Assignment $assignment, AssignmentMaterial $material, User $actor): void
    {
        Gate::forUser($actor)->authorize('manage', $assignment);
        $this->requireDraft($assignment);
        abort_unless($material->assignment_id === $assignment->id, 404);
        $path = $material->stored_path;
        $material->delete();
        Storage::disk('local')->delete($path);
        $this->event($assignment, null, null, $actor, 'material_removed');
    }

    public function student(User $user): StudentRecord
    {
        $student = StudentRecord::query()
            ->where('user_id', $user->id)
            ->whereNotNull('activated_at')
            ->first();
        abort_if($student === null, 403, 'This workspace requires an activated student account.');
        Gate::forUser($user)->authorize('view', $student);

        return $student;
    }

    /** @return Collection<int, AssignmentEligibility> */
    public function studentAssignments(StudentRecord $student): Collection
    {
        return AssignmentEligibility::query()
            ->with([
                'assignment.academicOffering.academicSession:id,name',
                'assignment.academicOffering.schoolGrade:id,name,code',
                'assignment.academicOffering.subject:id,name,code',
                'assignment.teacherRecord:id,first_name,last_name',
                'assignment.materials:id,assignment_id,original_name,size_bytes',
                'submission.attachments:id,assignment_submission_id,original_name,size_bytes',
            ])
            ->where('student_record_id', $student->id)
            ->whereHas('assignment', fn ($query) => $query->where('state', Assignment::STATE_PUBLISHED))
            ->latest('created_at')
            ->get();
    }

    public function eligibility(StudentRecord $student, Assignment $assignment): AssignmentEligibility
    {
        return AssignmentEligibility::query()
            ->where('assignment_id', $assignment->id)
            ->where('student_record_id', $student->id)
            ->firstOr(fn () => abort(403, 'This assignment is not available to your verified enrollment.'));
    }

    public function saveDraft(Assignment $assignment, StudentRecord $student, User $actor, ?string $response): AssignmentSubmission
    {
        Gate::forUser($actor)->authorize('viewAsStudent', $assignment);
        $this->requireOpen($assignment);

        return DB::transaction(function () use ($assignment, $student, $actor, $response): AssignmentSubmission {
            $submission = $this->draftSubmission($assignment, $student);
            $this->requireEditableSubmission($submission);
            $submission->update(['typed_response' => blank($response) ? null : trim((string) $response)]);
            $this->event($assignment, $submission, $student, $actor, 'submission_draft_saved');

            return $submission->refresh();
        });
    }

    public function addSubmissionAttachment(Assignment $assignment, StudentRecord $student, User $actor, UploadedFile $file): AssignmentSubmissionAttachment
    {
        Gate::forUser($actor)->authorize('viewAsStudent', $assignment);
        $this->requireOpen($assignment);
        $submission = $this->draftSubmission($assignment, $student);
        $this->requireEditableSubmission($submission);
        $path = $file->store("assignments/{$assignment->id}/submissions/{$submission->id}", 'local');
        if ($path === false) {
            throw new \RuntimeException('The submission attachment could not be stored.');
        }

        try {
            $attachment = AssignmentSubmissionAttachment::query()->create([
                'assignment_submission_id' => $submission->id,
                'student_record_id' => $student->id,
                'original_name' => $file->getClientOriginalName(),
                'stored_path' => $path,
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                'size_bytes' => $file->getSize(),
            ]);
            $this->event($assignment, $submission, $student, $actor, 'submission_attachment_added', ['attachment_id' => $attachment->id]);

            return $attachment;
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }
    }

    public function removeSubmissionAttachment(Assignment $assignment, AssignmentSubmissionAttachment $attachment, StudentRecord $student, User $actor): void
    {
        $submission = $attachment->submission;
        abort_unless($submission->assignment_id === $assignment->id && $submission->student_record_id === $student->id, 404);
        Gate::forUser($actor)->authorize('view', $submission);
        $this->requireOpen($assignment);
        $this->requireEditableSubmission($submission);
        $path = $attachment->stored_path;
        $attachment->delete();
        Storage::disk('local')->delete($path);
        $this->event($assignment, $submission, $student, $actor, 'submission_attachment_removed');
    }

    public function submit(Assignment $assignment, StudentRecord $student, User $actor): AssignmentSubmission
    {
        Gate::forUser($actor)->authorize('viewAsStudent', $assignment);
        $this->requireOpen($assignment);
        $eligibility = $this->eligibility($student, $assignment);

        return DB::transaction(function () use ($assignment, $student, $actor, $eligibility): AssignmentSubmission {
            $submission = AssignmentSubmission::query()
                ->where('assignment_id', $assignment->id)
                ->where('student_record_id', $student->id)
                ->lockForUpdate()
                ->first();

            if ($submission === null) {
                $submission = AssignmentSubmission::query()->create([
                    'assignment_id' => $assignment->id,
                    'assignment_eligibility_id' => $eligibility->id,
                    'student_record_id' => $student->id,
                    'academic_session_id' => $assignment->academicOffering()->value('academic_session_id'),
                    'status' => AssignmentSubmission::STATUS_DRAFT,
                ]);
            }
            $this->requireEditableSubmission($submission);
            if (blank($submission->typed_response) && ! $submission->attachments()->exists()) {
                throw ValidationException::withMessages(['submission' => 'Add a typed response or an attachment before submitting.']);
            }
            $submission->update([
                'status' => AssignmentSubmission::STATUS_SUBMITTED,
                'submitted_at' => now(),
            ]);
            $this->event($assignment, $submission, $student, $actor, 'submission_received');

            return $submission->refresh();
        }, attempts: 5);
    }

    /** @param array<string, mixed> $data */
    public function saveReview(AssignmentSubmission $submission, User $actor, array $data): AssignmentSubmission
    {
        Gate::forUser($actor)->authorize('review', $submission);
        if (! in_array($submission->status, [AssignmentSubmission::STATUS_SUBMITTED, AssignmentSubmission::STATUS_UNDER_REVIEW], true)) {
            throw ValidationException::withMessages(['review' => 'Only a submitted, unreleased response can be reviewed.']);
        }
        if ($data['awarded_marks'] !== null && (float) $data['awarded_marks'] > (float) $submission->assignment->maximum_marks) {
            throw ValidationException::withMessages(['awarded_marks' => 'Awarded marks cannot exceed the assignment maximum.']);
        }
        if (blank($data['feedback'] ?? null) && ($data['awarded_marks'] ?? null) === null) {
            throw ValidationException::withMessages(['feedback' => 'Add feedback or awarded marks before saving the review.']);
        }

        $before = ['status' => $submission->status, 'awarded_marks' => $submission->awarded_marks, 'has_feedback' => filled($submission->feedback)];
        $submission->update([
            'feedback' => blank($data['feedback'] ?? null) ? null : trim((string) $data['feedback']),
            'awarded_marks' => $data['awarded_marks'],
            'reviewed_by_user_id' => $actor->id,
            'review_saved_at' => now(),
            'status' => AssignmentSubmission::STATUS_UNDER_REVIEW,
        ]);
        $this->event($submission->assignment, $submission, $submission->studentRecord, $actor, 'review_saved', [
            'before' => $before,
            'after' => ['awarded_marks' => $submission->awarded_marks, 'has_feedback' => filled($submission->feedback)],
        ]);

        return $submission->refresh();
    }

    public function releaseReview(AssignmentSubmission $submission, User $actor): AssignmentSubmission
    {
        Gate::forUser($actor)->authorize('review', $submission);
        if ($submission->status !== AssignmentSubmission::STATUS_UNDER_REVIEW || (blank($submission->feedback) && $submission->awarded_marks === null)) {
            throw ValidationException::withMessages(['review' => 'Save feedback or marks before releasing the review.']);
        }
        $submission->update([
            'status' => AssignmentSubmission::STATUS_REVIEWED,
            'feedback_released_at' => now(),
        ]);
        $this->event($submission->assignment, $submission, $submission->studentRecord, $actor, 'review_released');

        return $submission->refresh();
    }

    private function requireDraft(Assignment $assignment): void
    {
        if ($assignment->state !== Assignment::STATE_DRAFT) {
            throw ValidationException::withMessages(['assignment' => 'A published assignment is locked and cannot be changed.']);
        }
    }

    private function requireOpen(Assignment $assignment): void
    {
        if ($assignment->state !== Assignment::STATE_PUBLISHED || $assignment->due_at->isPast()) {
            throw ValidationException::withMessages(['assignment' => 'This assignment is closed. Late submissions are not enabled.']);
        }
    }

    private function requireEditableSubmission(AssignmentSubmission $submission): void
    {
        if ($submission->status !== AssignmentSubmission::STATUS_DRAFT) {
            throw ValidationException::withMessages(['submission' => 'Submitted work is preserved and cannot be replaced.']);
        }
    }

    private function draftSubmission(Assignment $assignment, StudentRecord $student): AssignmentSubmission
    {
        $eligibility = $this->eligibility($student, $assignment);

        return AssignmentSubmission::query()->firstOrCreate([
            'assignment_id' => $assignment->id,
            'student_record_id' => $student->id,
        ], [
            'assignment_eligibility_id' => $eligibility->id,
            'academic_session_id' => $assignment->academicOffering()->value('academic_session_id'),
            'status' => AssignmentSubmission::STATUS_DRAFT,
        ]);
    }

    private function toUtc(string $value): CarbonImmutable
    {
        return CarbonImmutable::parse($value, self::SCHOOL_TIMEZONE)->utc();
    }

    /** @param array<string, mixed> $context */
    private function event(Assignment $assignment, ?AssignmentSubmission $submission, ?StudentRecord $student, User $actor, string $type, array $context = []): void
    {
        AssignmentEvent::query()->create([
            'assignment_id' => $assignment->id,
            'assignment_submission_id' => $submission?->id,
            'student_record_id' => $student?->id,
            'actor_user_id' => $actor->id,
            'event_type' => $type,
            'context' => $context,
            'created_at' => now(),
        ]);
    }
}
