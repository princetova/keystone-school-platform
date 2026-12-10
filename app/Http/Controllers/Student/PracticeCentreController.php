<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Practice\SavePracticeAnswerRequest;
use App\Http\Requests\Practice\StartPracticeRequest;
use App\Models\PracticeAttempt;
use App\Models\PracticeAttemptQuestion;
use App\Services\PracticeCentreService;
use App\Services\StudentAcademicWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class PracticeCentreController extends Controller
{
    public function index(Request $request, PracticeCentreService $practice, StudentAcademicWorkspaceService $academics): Response
    {
        $context = $academics->resolve($request->user());

        return Inertia::render('student/PracticeCentre', [
            'student' => $academics->identity($context['record']),
            'academic_context' => $academics->academicContext($context['enrollment']),
            'questions' => $practice->catalogue($request->user(), $request->only(['subject_id', 'topic', 'difficulty', 'collection_name', 'search'])),
            'filters' => $request->only(['subject_id', 'topic', 'difficulty', 'collection_name', 'search']),
            'options' => $practice->filterOptions($request->user()),
            'history' => $practice->history($request->user()),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function start(StartPracticeRequest $request, PracticeCentreService $practice): RedirectResponse
    {
        $attempt = $practice->start($request->user(), $request->validated());

        return to_route('student.practice.sessions.show', $attempt);
    }

    public function show(Request $request, PracticeAttempt $attempt, PracticeCentreService $practice, StudentAcademicWorkspaceService $academics): Response
    {
        $studentContext = $practice->studentContext($request->user());
        abort_unless($attempt->student_record_id === $studentContext['student']->id, 403);
        $attempt->load(['subject:id,name', 'schoolGrade:id,name', 'questions.version.options']);
        $context = $academics->resolve($request->user());

        return Inertia::render('student/PracticeSession', [
            'student' => $academics->identity($context['record']),
            'academic_context' => $academics->academicContext($context['enrollment']),
            'session' => $practice->attemptPayload($attempt),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function answer(SavePracticeAnswerRequest $request, PracticeAttempt $attempt, PracticeAttemptQuestion $attemptQuestion, PracticeCentreService $practice): RedirectResponse
    {
        $saved = $practice->answer($request->user(), $attempt, $attemptQuestion, (string) $request->validated('option_key'));

        return back()->with('status', $saved->status === PracticeAttempt::STATUS_EXPIRED ? 'The deadline passed. Your answers were finalized.' : 'Answer saved.');
    }

    public function submit(Request $request, PracticeAttempt $attempt, PracticeCentreService $practice): RedirectResponse
    {
        $practice->submit($request->user(), $attempt);

        return to_route('student.practice.sessions.show', $attempt)->with('status', 'Practice submitted. Your score and explanations are ready.');
    }
}
