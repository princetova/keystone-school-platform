<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Lesson;
use App\Models\LessonResource;
use App\Services\LessonWorkflowService;
use App\Services\StudentAcademicWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

final class StudentLessonController extends Controller
{
    public function index(Request $request, LessonWorkflowService $workflow, StudentAcademicWorkspaceService $academics): Response
    {
        $context = $academics->resolve($request->user());
        $lessons = $workflow->publishedForStudent($context['record']);

        return Inertia::render('student/Lessons', ['student' => $academics->identity($context['record']), 'academic_context' => $academics->academicContext($context['enrollment']), 'lessons' => $lessons->map(fn (Lesson $lesson): array => $this->summary($lesson))->values(), 'status' => $request->session()->get('status')]);
    }

    public function show(Request $request, Lesson $lesson, LessonWorkflowService $workflow, StudentAcademicWorkspaceService $academics): Response
    {
        $context = $academics->resolve($request->user());
        $lesson = $workflow->studentLesson($context['record'], $lesson);
        $version = $lesson->versions->first();

        return Inertia::render('student/Lesson', ['student' => $academics->identity($context['record']), 'academic_context' => $academics->academicContext($context['enrollment']), 'lesson' => [...$this->summary($lesson), 'content' => $version === null ? [] : $version->content, 'version_number' => $version?->version_number, 'resources' => $lesson->resources->map(fn (LessonResource $resource): array => ['id' => $resource->id, 'name' => $resource->original_name, 'size_bytes' => $resource->size_bytes, 'resource_type' => $resource->resource_type, 'external_url' => $resource->external_url, 'download_url' => $resource->stored_path ? route('student.lessons.resources.download', [$lesson, $resource]) : null])->values()], 'progress' => $lesson->progress()->where('student_record_id', $context['record']->id)->first()?->completed_at !== null]);
    }

    public function open(Request $request, Lesson $lesson, LessonWorkflowService $workflow, StudentAcademicWorkspaceService $academics): RedirectResponse
    {
        $context = $academics->resolve($request->user());
        $workflow->markOpened($context['record'], $lesson);

        return back();
    }

    public function complete(Request $request, Lesson $lesson, LessonWorkflowService $workflow, StudentAcademicWorkspaceService $academics): RedirectResponse
    {
        $context = $academics->resolve($request->user());
        $workflow->markCompleted($context['record'], $lesson);

        return back()->with('status', 'Lesson marked complete.');
    }

    public function download(Request $request, Lesson $lesson, LessonResource $resource, LessonWorkflowService $workflow, StudentAcademicWorkspaceService $academics): mixed
    {
        $context = $academics->resolve($request->user());
        $lesson = $workflow->studentLesson($context['record'], $lesson);
        abort_unless($resource->lesson_id === $lesson->id && $resource->stored_path !== null, 404);

        return Storage::disk('local')->download($resource->stored_path, $resource->original_name);
    }

    /** @return array<string, mixed> */
    private function summary(Lesson $lesson): array
    {
        return ['id' => $lesson->id, 'title' => $lesson->title, 'topic' => $lesson->topic, 'state' => $lesson->state, 'term' => $lesson->term, 'subject' => $lesson->academicOffering->subject->name, 'grade' => $lesson->academicOffering->schoolGrade->name, 'session' => $lesson->academicOffering->academicSession->name, 'published_at' => $lesson->published_at?->toIso8601String()];
    }
}
