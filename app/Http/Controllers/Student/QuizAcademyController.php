<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Quiz\MarkQuizReviewRequest;
use App\Http\Requests\Quiz\SaveQuizAnswerRequest;
use App\Http\Requests\Quiz\StartQuizRequest;
use App\Models\PracticeAttempt;
use App\Models\PracticeAttemptQuestion;
use App\Services\QuizAcademyService;
use App\Services\StudentAcademicWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class QuizAcademyController extends Controller
{
    public function index(Request $request, QuizAcademyService $quiz, StudentAcademicWorkspaceService $academics): Response
    {
        $context = $academics->resolve($request->user());

        return Inertia::render('student/QuizAcademy', [
            'student' => $academics->identity($context['record']),
            'academic_context' => $academics->academicContext($context['enrollment']),
            ...$quiz->dashboard($request->user()),
        ]);
    }

    public function start(StartQuizRequest $request, QuizAcademyService $quiz): RedirectResponse
    {
        return to_route('student.quiz-academy.sessions.show', $quiz->start($request->user(), $request->validated()));
    }

    public function show(Request $request, PracticeAttempt $attempt, QuizAcademyService $quiz, StudentAcademicWorkspaceService $academics): Response
    {
        $context = $academics->resolve($request->user());
        abort_unless($attempt->student_record_id === $context['record']->id, 403);
        if ($attempt->status === PracticeAttempt::STATUS_IN_PROGRESS && $attempt->deadline_at !== null && now()->greaterThanOrEqualTo($attempt->deadline_at)) {
            $quiz->submit($request->user(), $attempt);
            $attempt->refresh();
        }
        $attempt->load(['subject:id,name', 'schoolGrade:id,name', 'questions.version.options']);

        return Inertia::render('student/QuizSession', [
            'student' => $academics->identity($context['record']),
            'academic_context' => $academics->academicContext($context['enrollment']),
            'session' => $quiz->payload($attempt),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function answer(SaveQuizAnswerRequest $request, PracticeAttempt $attempt, PracticeAttemptQuestion $attemptQuestion, QuizAcademyService $quiz): RedirectResponse
    {
        $saved = $quiz->answer($request->user(), $attempt, $attemptQuestion, (string) $request->validated('option_key'));

        return back()->with('status', $saved->status === PracticeAttempt::STATUS_EXPIRED ? 'The deadline passed. Your answers were finalized.' : 'Answer saved.');
    }

    public function review(MarkQuizReviewRequest $request, PracticeAttempt $attempt, PracticeAttemptQuestion $attemptQuestion, QuizAcademyService $quiz): RedirectResponse
    {
        $quiz->markForReview($request->user(), $attempt, $attemptQuestion, (bool) $request->validated('marked'));

        return back()->with('status', 'Review mark updated.');
    }

    public function submit(Request $request, PracticeAttempt $attempt, QuizAcademyService $quiz): RedirectResponse
    {
        $result = $quiz->submit($request->user(), $attempt);

        return to_route('student.quiz-academy.sessions.show', $attempt)->with('status', $result->status === PracticeAttempt::STATUS_EXPIRED ? 'The deadline passed. Your quiz was finalized.' : 'Quiz finalized. Your results are ready.');
    }
}
