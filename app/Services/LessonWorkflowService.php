<?php

namespace App\Services;

use App\Models\Lesson;
use App\Models\LessonEvent;
use App\Models\LessonResource;
use App\Models\LessonVersion;
use App\Models\StudentLessonProgress;
use App\Models\StudentRecord;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

final class LessonWorkflowService
{
    public const SCHOOL_TIMEZONE = 'Africa/Lagos';

    public function __construct(private readonly AssignmentWorkflowService $assignments) {}

    /** @return Collection<int, TeachingAssignment> */
    public function scopes(User $user): Collection
    {
        $teacher = TeacherRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->first();

        return $teacher === null ? new Collection : $this->assignments->teacherScopes($teacher);
    }

    /** @return Collection<int, Lesson> */
    public function index(User $user, ?string $state = null): Collection
    {
        $teacher = TeacherRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->first();
        $query = Lesson::query()->with(['academicOffering.academicSession:id,name', 'academicOffering.schoolGrade:id,name', 'academicOffering.subject:id,name', 'teacherRecord:id,first_name,last_name'])
            ->when($teacher !== null && ! $user->can_review_lessons && ! $user->can_publish_lessons, fn ($q) => $q->where('teacher_record_id', $teacher->id))
            ->when($teacher === null && ! $user->can_review_lessons && ! $user->can_publish_lessons, fn ($q) => $q->whereRaw('1 = 0'))
            ->when($state !== null && $state !== '', fn ($q) => $q->where('state', $state))
            ->latest();

        return $query->get();
    }

    /** @param array<string, mixed> $data */
    public function createDraft(User $actor, array $data): Lesson
    {
        $teacher = $this->assignments->activeTeacher($actor);
        $scope = TeachingAssignment::query()->whereKey($data['teaching_assignment_id'])->where('teacher_record_id', $teacher->id)->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1)->whereHas('academicOffering.academicSession', fn ($q) => $q->where('current_marker', 1))->first();
        if ($scope === null) {
            throw ValidationException::withMessages(['teaching_assignment_id' => 'Select one of your active current-session teaching assignments.']);
        }

        return DB::transaction(function () use ($actor, $teacher, $scope, $data): Lesson {
            $lesson = Lesson::query()->create([
                'teaching_assignment_id' => $scope->id, 'academic_offering_id' => $scope->academic_offering_id, 'teacher_record_id' => $teacher->id,
                'term' => trim((string) $data['term']), 'title' => trim((string) $data['title']), 'topic' => trim((string) $data['topic']),
                'subtopic' => blank($data['subtopic'] ?? null) ? null : trim((string) $data['subtopic']), 'lesson_sequence' => $data['lesson_sequence'] ?? null,
                'estimated_duration_minutes' => $data['estimated_duration_minutes'] ?? null, 'state' => Lesson::STATE_DRAFT,
                'created_by_user_id' => $actor->id, 'updated_by_user_id' => $actor->id,
            ]);
            $lesson->versions()->create(['version_number' => 1, 'created_by_user_id' => $actor->id, 'content' => $this->content($data), 'state' => LessonVersion::STATE_DRAFT]);
            $this->event($lesson, $actor, 'lesson_created', null, Lesson::STATE_DRAFT);

            return $lesson->refresh();
        });
    }

    /** @param array<string, mixed> $data */
    public function updateDraft(Lesson $lesson, User $actor, array $data): Lesson
    {
        Gate::forUser($actor)->authorize('manage', $lesson);
        if (! in_array($lesson->state, [Lesson::STATE_DRAFT, Lesson::STATE_RETURNED], true)) {
            throw ValidationException::withMessages(['lesson' => 'Only draft or returned lessons can be edited.']);
        }

        return DB::transaction(function () use ($lesson, $actor, $data): Lesson {
            $version = $this->editableVersion($lesson, $actor);
            $lesson->update([
                'term' => trim((string) $data['term']), 'title' => trim((string) $data['title']), 'topic' => trim((string) $data['topic']),
                'subtopic' => blank($data['subtopic'] ?? null) ? null : trim((string) $data['subtopic']), 'lesson_sequence' => $data['lesson_sequence'] ?? null,
                'estimated_duration_minutes' => $data['estimated_duration_minutes'] ?? null, 'state' => Lesson::STATE_DRAFT,
                'returned_at' => null, 'updated_by_user_id' => $actor->id,
            ]);
            $version->update(['content' => $this->content($data), 'state' => LessonVersion::STATE_DRAFT, 'review_feedback' => null]);
            $this->event($lesson, $actor, 'lesson_updated', $lesson->getOriginal('state'), Lesson::STATE_DRAFT);

            return $lesson->refresh();
        });
    }

    public function submit(Lesson $lesson, User $actor): Lesson
    {
        Gate::forUser($actor)->authorize('manage', $lesson);
        if (! in_array($lesson->state, [Lesson::STATE_DRAFT, Lesson::STATE_RETURNED], true)) {
            throw ValidationException::withMessages(['lesson' => 'This lesson is not ready for submission.']);
        }

        return $this->transition($lesson, $actor, Lesson::STATE_SUBMITTED, 'lesson_submitted', ['submitted_at' => now()], fn (LessonVersion $v) => $v->update(['state' => LessonVersion::STATE_SUBMITTED]));
    }

    public function startReview(Lesson $lesson, User $actor): Lesson
    {
        Gate::forUser($actor)->authorize('review-lessons');
        if ($lesson->state !== Lesson::STATE_SUBMITTED) {
            throw ValidationException::withMessages(['lesson' => 'Only submitted lessons can enter review.']);
        }

        return $this->transition($lesson, $actor, Lesson::STATE_UNDER_REVIEW, 'review_started', [], fn (LessonVersion $v) => $v->update(['state' => LessonVersion::STATE_UNDER_REVIEW]));
    }

    public function returnForCorrection(Lesson $lesson, User $actor, string $feedback): Lesson
    {
        Gate::forUser($actor)->authorize('review-lessons');
        if (! in_array($lesson->state, [Lesson::STATE_SUBMITTED, Lesson::STATE_UNDER_REVIEW], true)) {
            throw ValidationException::withMessages(['lesson' => 'Only lessons in review can be returned.']);
        }

        return $this->transition($lesson, $actor, Lesson::STATE_RETURNED, 'lesson_returned', ['returned_at' => now()], function (LessonVersion $v) use ($actor, $feedback): void {
            $v->update(['state' => LessonVersion::STATE_RETURNED, 'review_feedback' => trim($feedback), 'reviewed_by_user_id' => $actor->id, 'reviewed_at' => now()]);
        });
    }

    public function approve(Lesson $lesson, User $actor): Lesson
    {
        Gate::forUser($actor)->authorize('review-lessons');
        if ($lesson->state !== Lesson::STATE_UNDER_REVIEW) {
            throw ValidationException::withMessages(['lesson' => 'Only lessons under review can be approved.']);
        }

        return $this->transition($lesson, $actor, Lesson::STATE_APPROVED, 'lesson_approved', ['approved_at' => now()], function (LessonVersion $v) use ($actor): void {
            $v->update(['state' => LessonVersion::STATE_APPROVED, 'reviewed_by_user_id' => $actor->id, 'reviewed_at' => now()]);
        });
    }

    public function publish(Lesson $lesson, User $actor): Lesson
    {
        Gate::forUser($actor)->authorize('publish-lessons');
        if ($lesson->state !== Lesson::STATE_APPROVED) {
            throw ValidationException::withMessages(['lesson' => 'Only approved lessons can be published.']);
        }

        return $this->transition($lesson, $actor, Lesson::STATE_PUBLISHED, 'lesson_published', ['published_at' => now()], function (LessonVersion $v) use ($actor): void {
            $v->update(['state' => LessonVersion::STATE_PUBLISHED, 'published_by_user_id' => $actor->id, 'published_at' => now()]);
        });
    }

    public function archive(Lesson $lesson, User $actor): Lesson
    {
        Gate::forUser($actor)->authorize('publish-lessons');
        if ($lesson->state === Lesson::STATE_ARCHIVED) {
            return $lesson;
        }

        return $this->transition($lesson, $actor, Lesson::STATE_ARCHIVED, 'lesson_archived', ['archived_at' => now()]);
    }

    public function addResource(Lesson $lesson, User $actor, ?UploadedFile $file, ?string $url): LessonResource
    {
        Gate::forUser($actor)->authorize('manage', $lesson);
        if (! in_array($lesson->state, [Lesson::STATE_DRAFT, Lesson::STATE_RETURNED], true)) {
            throw ValidationException::withMessages(['resource' => 'Resources can only be changed on a draft or returned lesson.']);
        }
        $version = $this->editableVersion($lesson, $actor);
        if ($file !== null) {
            $path = $file->store("lessons/{$lesson->id}/resources", 'local');
            if ($path === false) {
                throw new \RuntimeException('Resource could not be stored.');
            }
            try {
                return LessonResource::query()->create(['lesson_id' => $lesson->id, 'lesson_version_id' => $version->id, 'uploaded_by_user_id' => $actor->id, 'original_name' => basename($file->getClientOriginalName()), 'stored_path' => $path, 'mime_type' => $file->getMimeType(), 'size_bytes' => $file->getSize(), 'resource_type' => 'file']);
            } catch (\Throwable $e) {
                Storage::disk('local')->delete($path);
                throw $e;
            }
        }

        return LessonResource::query()->create(['lesson_id' => $lesson->id, 'lesson_version_id' => $version->id, 'uploaded_by_user_id' => $actor->id, 'original_name' => $url, 'external_url' => $url, 'resource_type' => 'link']);
    }

    public function removeResource(Lesson $lesson, LessonResource $resource, User $actor): void
    {
        Gate::forUser($actor)->authorize('manage', $lesson);
        abort_unless($resource->lesson_id === $lesson->id, 404);
        if (! in_array($lesson->state, [Lesson::STATE_DRAFT, Lesson::STATE_RETURNED], true)) {
            throw ValidationException::withMessages(['resource' => 'Published resources are immutable.']);
        }
        $path = $resource->stored_path;
        $resource->delete();
        if ($path) {
            Storage::disk('local')->delete($path);
        }
    }

    /** @return Collection<int, Lesson> */
    public function publishedForStudent(StudentRecord $student): Collection
    {
        $enrollment = $student->enrollments()->where('status', 'enrolled')->where('current_marker', 1)->whereHas('academicSession', fn ($q) => $q->where('current_marker', 1))->first();
        if ($enrollment === null) {
            return new Collection;
        }

        return Lesson::query()->with(['academicOffering.subject:id,name,code', 'academicOffering.schoolGrade:id,name', 'academicOffering.academicSession:id,name', 'versions' => fn ($q) => $q->where('state', LessonVersion::STATE_PUBLISHED)->latest('version_number'), 'resources' => fn ($q) => $q->whereHas('version', fn ($v) => $v->where('state', LessonVersion::STATE_PUBLISHED))])->where('state', Lesson::STATE_PUBLISHED)->whereHas('academicOffering', fn ($q) => $q->where('academic_session_id', $enrollment->academic_session_id)->where('school_grade_id', $enrollment->school_grade_id))->latest('published_at')->get();
    }

    public function studentLesson(StudentRecord $student, Lesson $lesson): Lesson
    {
        abort_unless($this->publishedForStudent($student)->contains('id', $lesson->id), 403, 'This lesson is not available to your verified enrollment.');

        return $lesson->load(['academicOffering.subject:id,name,code', 'academicOffering.schoolGrade:id,name', 'academicOffering.academicSession:id,name', 'versions' => fn ($q) => $q->where('state', LessonVersion::STATE_PUBLISHED)->latest('version_number'), 'resources' => fn ($q) => $q->whereHas('version', fn ($v) => $v->where('state', LessonVersion::STATE_PUBLISHED))]);
    }

    public function markOpened(StudentRecord $student, Lesson $lesson): StudentLessonProgress
    {
        return $this->progress($student, $lesson, false);
    }

    public function markCompleted(StudentRecord $student, Lesson $lesson): StudentLessonProgress
    {
        return $this->progress($student, $lesson, true);
    }

    private function progress(StudentRecord $student, Lesson $lesson, bool $complete): StudentLessonProgress
    {
        $this->studentLesson($student, $lesson);
        $version = $lesson->versions()->where('state', LessonVersion::STATE_PUBLISHED)->latest('version_number')->firstOrFail();

        $attributes = ['lesson_version_id' => $version->id, 'opened_at' => now()];
        if ($complete) {
            $attributes['completed_at'] = now();
        }

        return StudentLessonProgress::query()->updateOrCreate(['lesson_id' => $lesson->id, 'student_record_id' => $student->id], $attributes);
    }

    private function editableVersion(Lesson $lesson, User $actor): LessonVersion
    {
        $version = $lesson->versions()->latest('version_number')->firstOrFail();
        if ($version->state === LessonVersion::STATE_RETURNED) {
            return $lesson->versions()->create(['version_number' => ((int) $version->version_number) + 1, 'created_by_user_id' => $actor->id, 'content' => $version->content, 'state' => LessonVersion::STATE_DRAFT]);
        }

        return $version;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, string>
     */
    private function content(array $data): array
    {
        return ['summary' => trim((string) ($data['summary'] ?? '')), 'objectives' => trim((string) ($data['objectives'] ?? '')), 'lesson_notes' => trim((string) ($data['lesson_notes'] ?? '')), 'activities' => trim((string) ($data['activities'] ?? '')), 'check_for_understanding' => trim((string) ($data['check_for_understanding'] ?? '')), 'homework' => trim((string) ($data['homework'] ?? ''))];
    }

    /** @param array<string,mixed> $attributes */
    private function transition(Lesson $lesson, User $actor, string $state, string $action, array $attributes = [], ?callable $versionUpdate = null): Lesson
    {
        return DB::transaction(function () use ($lesson, $actor, $state, $action, $attributes, $versionUpdate): Lesson {
            $locked = Lesson::query()->whereKey($lesson->id)->lockForUpdate()->firstOrFail();
            $from = $locked->state;
            $locked->update([...$attributes, 'state' => $state, 'updated_by_user_id' => $actor->id]);
            $version = $locked->versions()->latest('version_number')->firstOrFail();
            if ($versionUpdate) {
                $versionUpdate($version);
            } $this->event($locked, $actor, $action, $from, $state);

            return $locked->refresh();
        }, attempts: 5);
    }

    /** @param array<string,mixed> $context */
    private function event(Lesson $lesson, User $actor, string $action, ?string $from, ?string $to, array $context = []): void
    {
        LessonEvent::query()->create(['lesson_id' => $lesson->id, 'actor_user_id' => $actor->id, 'action' => $action, 'from_state' => $from, 'to_state' => $to, 'context' => $context, 'created_at' => now()]);
    }
}
