<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lessons\ReviewLessonRequest;
use App\Http\Requests\Lessons\StoreLessonRequest;
use App\Http\Requests\Lessons\StoreLessonResourceRequest;
use App\Http\Requests\Lessons\UpdateLessonRequest;
use App\Models\Lesson;
use App\Models\LessonEvent;
use App\Models\LessonResource;
use App\Models\TeacherRecord;
use App\Services\LessonWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

final class LessonController extends Controller
{
    public function index(Request $request, LessonWorkflowService $workflow): Response
    {
        return Inertia::render('staff/lessons/Index', ['lessons' => $workflow->index($request->user(), $request->string('state')->toString() ?: null)->map(fn (Lesson $lesson): array => $this->summary($lesson))->values(), 'scopes' => $workflow->scopes($request->user())->map(fn ($scope): array => ['id' => $scope->id, 'label' => $scope->academicOffering->schoolGrade->name.' · '.$scope->academicOffering->subject->name, 'grade' => $scope->academicOffering->schoolGrade->name, 'subject' => $scope->academicOffering->subject->name, 'session' => $scope->academicOffering->academicSession->name])->values(), 'active_state' => $request->string('state')->toString() ?: null, 'status' => $request->session()->get('status'), 'can_review' => $request->user()->can_review_lessons, 'can_publish' => $request->user()->can_publish_lessons, 'teacher' => $this->identity($request)]);
    }

    public function create(Request $request, LessonWorkflowService $workflow): Response
    {
        return Inertia::render('staff/lessons/Editor', ['lesson' => null, 'scopes' => $workflow->scopes($request->user())->map(fn ($scope): array => ['id' => $scope->id, 'label' => $scope->academicOffering->schoolGrade->name.' · '.$scope->academicOffering->subject->name, 'session' => $scope->academicOffering->academicSession->name])->values(), 'teacher' => $this->identity($request), 'status' => $request->session()->get('status')]);
    }

    public function store(StoreLessonRequest $request, LessonWorkflowService $workflow): RedirectResponse
    {
        $lesson = $workflow->createDraft($request->user(), $request->validated());

        return to_route('staff.lessons.show', $lesson)->with('status', 'Lesson draft created.');
    }

    public function show(Request $request, Lesson $lesson, LessonWorkflowService $workflow): Response
    {
        $this->authorizeView($request, $lesson);
        $this->load($lesson);

        return Inertia::render('staff/lessons/Editor', ['lesson' => $this->payload($lesson), 'scopes' => [], 'teacher' => $this->identity($request), 'status' => $request->session()->get('status'), 'can_review' => $request->user()->can_review_lessons, 'can_publish' => $request->user()->can_publish_lessons]);
    }

    public function update(UpdateLessonRequest $request, Lesson $lesson, LessonWorkflowService $workflow): RedirectResponse
    {
        $workflow->updateDraft($lesson, $request->user(), $request->validated());

        return back()->with('status', 'Lesson draft saved.');
    }

    public function submit(Request $request, Lesson $lesson, LessonWorkflowService $workflow): RedirectResponse
    {
        $workflow->submit($lesson, $request->user());

        return back()->with('status', 'Lesson submitted for review.');
    }

    public function startReview(Request $request, Lesson $lesson, LessonWorkflowService $workflow): RedirectResponse
    {
        $workflow->startReview($lesson, $request->user());

        return back()->with('status', 'Lesson moved into review.');
    }

    public function returnForCorrection(ReviewLessonRequest $request, Lesson $lesson, LessonWorkflowService $workflow): RedirectResponse
    {
        $workflow->returnForCorrection($lesson, $request->user(), $request->validated('feedback'));

        return back()->with('status', 'Lesson returned to the teacher with feedback.');
    }

    public function approve(Request $request, Lesson $lesson, LessonWorkflowService $workflow): RedirectResponse
    {
        $workflow->approve($lesson, $request->user());

        return back()->with('status', 'Lesson approved for publication.');
    }

    public function publish(Request $request, Lesson $lesson, LessonWorkflowService $workflow): RedirectResponse
    {
        $workflow->publish($lesson, $request->user());

        return back()->with('status', 'Lesson published to eligible students.');
    }

    public function archive(Request $request, Lesson $lesson, LessonWorkflowService $workflow): RedirectResponse
    {
        $workflow->archive($lesson, $request->user());

        return to_route('staff.lessons.index')->with('status', 'Lesson archived.');
    }

    public function resource(StoreLessonResourceRequest $request, Lesson $lesson, LessonWorkflowService $workflow): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('manage', $lesson);
        $workflow->addResource($lesson, $request->user(), $request->file('resource'), $request->validated('external_url'));

        return back()->with('status', 'Private lesson resource added.');
    }

    public function destroyResource(Request $request, Lesson $lesson, LessonResource $resource, LessonWorkflowService $workflow): RedirectResponse
    {
        Gate::forUser($request->user())->authorize('manage', $lesson);
        $workflow->removeResource($lesson, $resource, $request->user());

        return back()->with('status', 'Lesson resource removed.');
    }

    public function download(Request $request, Lesson $lesson, LessonResource $resource): mixed
    {
        abort_unless($resource->lesson_id === $lesson->id && $resource->stored_path !== null, 404);
        abort_unless($request->user()->can_review_lessons || $request->user()->can_publish_lessons || Gate::forUser($request->user())->check('manage', $lesson), 403);

        return Storage::disk('local')->download($resource->stored_path, $resource->original_name);
    }

    private function load(Lesson $lesson): void
    {
        $lesson->load(['academicOffering.academicSession:id,name', 'academicOffering.schoolGrade:id,name', 'academicOffering.subject:id,name', 'teacherRecord:id,first_name,last_name', 'versions' => fn ($q) => $q->latest('version_number'), 'resources', 'events.actor:id,name']);
    }

    /** @return array{first_name:string,full_name:string,email:string} */
    private function identity(Request $request): array
    {
        $teacher = TeacherRecord::query()->where('user_id', $request->user()->id)->first();

        return ['first_name' => $teacher === null ? str($request->user()->name)->before(' ')->toString() : $teacher->first_name, 'full_name' => $teacher === null ? $request->user()->name : trim($teacher->first_name.' '.$teacher->last_name), 'email' => $request->user()->email];
    }

    private function authorizeView(Request $request, Lesson $lesson): void
    {
        if (! $request->user()->can_review_lessons && ! $request->user()->can_publish_lessons) {
            Gate::forUser($request->user())->authorize('manage', $lesson);
        }
    }

    /** @return array<string, mixed> */
    private function summary(Lesson $lesson): array
    {
        return ['id' => $lesson->id, 'title' => $lesson->title, 'topic' => $lesson->topic, 'state' => $lesson->state, 'term' => $lesson->term, 'subject' => $lesson->academicOffering->subject->name, 'grade' => $lesson->academicOffering->schoolGrade->name, 'session' => $lesson->academicOffering->academicSession->name, 'updated_at' => $lesson->updated_at?->toIso8601String(), 'published_at' => $lesson->published_at?->toIso8601String()];
    }

    /** @return array<string, mixed> */
    private function payload(Lesson $lesson): array
    {
        $latest = $lesson->versions->first();

        return [...$this->summary($lesson), 'subtopic' => $lesson->subtopic, 'lesson_sequence' => $lesson->lesson_sequence, 'estimated_duration_minutes' => $lesson->estimated_duration_minutes, 'content' => $latest === null ? [] : $latest->content, 'review_feedback' => $latest?->review_feedback, 'version_number' => $latest?->version_number, 'resources' => $lesson->resources->map(fn (LessonResource $r): array => ['id' => $r->id, 'name' => $r->original_name, 'size_bytes' => $r->size_bytes, 'resource_type' => $r->resource_type, 'external_url' => $r->external_url, 'download_url' => $r->stored_path ? route('staff.lessons.resources.download', [$lesson, $r]) : null])->values(), 'events' => $lesson->events->map(fn (LessonEvent $e): array => ['action' => $e->action, 'from_state' => $e->from_state, 'to_state' => $e->to_state, 'actor' => $e->actor?->name, 'created_at' => $e->created_at->toIso8601String()])->values()];
    }
}
