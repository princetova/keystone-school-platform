<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationAttemptAnswer;
use App\Models\ExaminationQuestionFlag;
use App\Models\ExaminationQuestionProblemReport;
use App\Models\ExaminationSchedule;
use App\Services\ExaminationAttemptService;
use App\Services\HybridExaminationService;
use App\Services\OfflineExaminationSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

final class ExaminationAttemptController extends Controller
{
    public function start(Request $request, ExaminationSchedule $schedule, ExaminationAttemptService $service): RedirectResponse
    {
        $attempt = $service->start($request->user(), $schedule);

        return to_route('student.examinations.attempts.show', $attempt);
    }

    public function show(Request $request, ExaminationAttempt $attempt, ExaminationAttemptService $service, HybridExaminationService $hybrid): Response
    {
        Gate::authorize('view', $attempt);
        $attempt = $service->finalizeIfExpired($attempt);
        $attempt->load(['schedule.academicOffering.subject:id,name', 'approvedVersion:id,snapshot', 'studentRecord:id,first_name,last_name,registration_number']);
        $metadata = $attempt->approvedVersion->snapshot['metadata'];
        $hybridMode = ($metadata['response_mode'] ?? 'digital') === 'hybrid';
        if ($attempt->status === ExaminationAttempt::STATUS_SUBMITTED) {
            return Inertia::render('student/examinations/Receipt', [
                'attempt' => ['id' => $attempt->id, 'title' => $metadata['title'], 'subject' => $attempt->schedule->academicOffering->subject->name, 'response_mode' => $metadata['response_mode'] ?? 'digital', 'paper_theory_status' => $hybridMode ? $hybrid->ensureAssessment($attempt)->status : null, 'submitted_at' => $attempt->submitted_at?->timezone('Africa/Lagos')->toIso8601String(), 'submission_reason' => $attempt->submission_reason, 'receipt_code' => $attempt->receipt_code],
            ]);
        }

        $approvedQuestions = $attempt->approvedVersion->snapshot['questions'] ?? [];
        $questionIndexes = collect(range(1, count($approvedQuestions)))->filter(function (int $index) use ($approvedQuestions, $hybridMode): bool {
            $question = $approvedQuestions[$index - 1] ?? null;

            return ! $hybridMode || (is_array($question) && ($question['question_type'] ?? null) === 'objective');
        });
        $answers = ExaminationAttemptAnswer::query()->where('examination_attempt_id', $attempt->id)->get()->keyBy('question_index');
        $flags = ExaminationQuestionFlag::query()->where('examination_attempt_id', $attempt->id)->get()->keyBy('question_index');
        $reports = ExaminationQuestionProblemReport::query()->where('examination_attempt_id', $attempt->id)->get()->keyBy('question_index');

        return Inertia::render('student/examinations/Attempt', [
            'attempt' => [
                'id' => $attempt->id,
                'approved_version_id' => $attempt->examination_approved_version_id,
                'title' => $metadata['title'],
                'response_mode' => $metadata['response_mode'] ?? 'digital',
                'subject' => $attempt->schedule->academicOffering->subject->name,
                'deadline_at' => $attempt->deadline_at->toIso8601String(),
                'server_now' => now()->toIso8601String(),
                'student' => ['full_name' => trim($attempt->studentRecord->first_name.' '.$attempt->studentRecord->last_name), 'registration_number' => $attempt->studentRecord->registration_number],
            ],
            'questions' => $questionIndexes->map(fn (int $index) => $service->studentQuestion($attempt, $index))->values(),
            'answers' => $answers->mapWithKeys(fn (ExaminationAttemptAnswer $answer) => [(string) $answer->question_index => ['objective_option_key' => $answer->objective_option_key, 'theory_text' => $answer->theory_text, 'handwriting_strokes' => $answer->handwriting_strokes ?? [], 'client_sequence' => $answer->client_sequence, 'server_saved_at' => $answer->server_saved_at->toIso8601String()]]),
            'flags' => $flags->mapWithKeys(fn (ExaminationQuestionFlag $flag) => [(string) $flag->question_index => $flag->marked_for_review]),
            'reports' => $reports->mapWithKeys(fn (ExaminationQuestionProblemReport $report) => [(string) $report->question_index => ['category' => $report->category, 'explanation' => $report->explanation]]),
        ]);
    }

    public function saveAnswer(Request $request, ExaminationAttempt $attempt, int $questionIndex, ExaminationAttemptService $service): JsonResponse
    {
        Gate::authorize('update', $attempt);
        $data = $request->validate([
            'client_sequence' => ['required', 'integer', 'min:1'],
            'objective_option_key' => ['nullable', 'string', 'max:8'],
            'theory_text' => ['nullable', 'string', 'max:20000'],
            'handwriting_strokes' => ['nullable', 'array', 'max:500'],
        ]);

        return response()->json(['acknowledged' => true] + $service->saveAnswer($attempt, $questionIndex, $data));
    }

    public function heartbeat(Request $request, ExaminationAttempt $attempt, ExaminationAttemptService $service): JsonResponse
    {
        Gate::authorize('update', $attempt);

        return response()->json(['acknowledged' => true] + $service->heartbeat($attempt));
    }

    public function prepareOffline(Request $request, ExaminationAttempt $attempt, OfflineExaminationSyncService $service): JsonResponse
    {
        Gate::authorize('update', $attempt);

        return response()->json(['acknowledged' => true, 'offline_package' => $service->prepare($attempt)]);
    }

    public function synchronizeOffline(Request $request, ExaminationAttempt $attempt, OfflineExaminationSyncService $service): JsonResponse
    {
        Gate::authorize('update', $attempt);
        $data = $request->validate([
            'operations' => ['array', 'max:50'],
            'operations.*.operation_id' => ['required', 'uuid'],
            'operations.*.approved_version_id' => ['required', 'integer', 'min:1'],
            'operations.*.question_index' => ['required', 'integer', 'min:1'],
            'operations.*.client_sequence' => ['required', 'integer', 'min:1'],
            'operations.*.objective_option_key' => ['nullable', 'string', 'max:8'],
            'operations.*.theory_text' => ['nullable', 'string', 'max:20000'],
            'operations.*.handwriting_strokes' => ['nullable', 'array', 'max:500'],
            'submission_intent' => ['nullable', 'array'],
            'submission_intent.intent_id' => ['required_with:submission_intent', 'uuid'],
        ]);

        return response()->json(['acknowledged' => true] + $service->synchronize($attempt, $data['operations'] ?? [], $data['submission_intent'] ?? null));
    }

    public function markForReview(Request $request, ExaminationAttempt $attempt, int $questionIndex, ExaminationAttemptService $service): JsonResponse
    {
        Gate::authorize('update', $attempt);
        $data = $request->validate(['marked' => ['required', 'boolean']]);
        $service->markForReview($attempt, $questionIndex, (bool) $data['marked']);

        return response()->json(['acknowledged' => true, 'marked' => (bool) $data['marked']]);
    }

    public function reportProblem(Request $request, ExaminationAttempt $attempt, int $questionIndex, ExaminationAttemptService $service): JsonResponse
    {
        Gate::authorize('update', $attempt);
        $data = $request->validate(['category' => ['required', Rule::in(['unclear_question', 'missing_media', 'incorrect_options', 'formatting_problem'])], 'explanation' => ['nullable', 'string', 'max:2000']]);
        $service->reportProblem($attempt, $questionIndex, (string) $data['category'], $data['explanation'] ?? null);

        return response()->json(['acknowledged' => true]);
    }

    public function submit(Request $request, ExaminationAttempt $attempt, ExaminationAttemptService $service): RedirectResponse
    {
        Gate::authorize('view', $attempt);
        $data = $request->validate(['confirmed' => ['accepted']]);
        $attempt = $service->submit($attempt);

        return to_route('student.examinations.attempts.show', $attempt)->with('status', 'Your examination was confirmed by the server.');
    }
}
