<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationPaperTheoryAssessment;
use App\Models\ExaminationTheoryMark;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Services\ExaminationTheoryMarkingService;
use App\Services\HybridExaminationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

final class ExaminationScriptController extends Controller
{
    public function index(Request $request): Response
    {
        $teacher = $this->teacher($request);
        $offeringIds = $this->offeringIds($teacher->id);
        $attempts = ExaminationAttempt::query()
            ->with([
                'schedule.academicOffering.academicSession:id,name',
                'schedule.academicOffering.schoolGrade:id,name',
                'schedule.academicOffering.subject:id,name',
                'schedule.approvedVersion.draft:id,title,examination_type',
                'studentRecord:id,first_name,last_name,registration_number',
                'markingRun:id,examination_attempt_id,status,objective_total,objective_question_count,marked_question_count,error_code',
                'answers:id,examination_attempt_id,question_type',
                'theoryMarks:id,examination_attempt_id,question_index,status,awarded_marks,maximum_marks',
                'paperTheoryAssessment:id,examination_attempt_id,theory_maximum,awarded_marks,status,received_at,finalized_at',
            ])
            ->where('status', ExaminationAttempt::STATUS_SUBMITTED)
            ->whereHas('schedule', fn ($query) => $query->whereIn('academic_offering_id', $offeringIds))
            ->latest('submitted_at')
            ->get();

        return Inertia::render('teacher/examinations/Scripts', [
            'teacher' => $this->teacherProps($teacher),
            'scripts' => $attempts->map(fn (ExaminationAttempt $attempt): array => $this->scriptSummary($attempt))->values(),
        ]);
    }

    public function show(Request $request, ExaminationAttempt $attempt): Response
    {
        Gate::authorize('viewTeacherScript', $attempt);
        $teacher = $this->teacher($request);
        $attempt->load([
            'schedule.academicOffering.academicSession:id,name',
            'schedule.academicOffering.schoolGrade:id,name',
            'schedule.academicOffering.subject:id,name',
            'schedule.approvedVersion.draft:id,title,examination_type',
            'studentRecord:id,first_name,last_name,registration_number',
            'answers',
            'theoryMarks',
            'problemReports',
            'markingRun.objectiveMarks',
            'paperTheoryAssessment',
        ]);
        $hybrid = app(HybridExaminationService::class)->isHybrid($attempt->approvedVersion);
        $paperTheoryStatus = $attempt->paperTheoryAssessment === null ? ExaminationPaperTheoryAssessment::STATUS_AWAITING_SCRIPT : $attempt->paperTheoryAssessment->status;
        $questions = $attempt->approvedVersion->snapshot['questions'] ?? [];
        $answers = $attempt->answers->keyBy('question_index');
        $marks = $attempt->markingRun?->objectiveMarks->keyBy('question_index') ?? collect();
        $theoryMarks = $attempt->theoryMarks->keyBy('question_index');
        $questionProps = [];
        foreach ($questions as $offset => $question) {
            $index = $offset + 1;
            $answer = $answers->get($index);
            $mark = $marks->get($index);
            $theoryMark = $theoryMarks->get($index);
            $questionProps[] = [
                'index' => $index,
                'number_label' => is_array($question) ? ($question['number_label'] ?? (string) $index) : (string) $index,
                'question_type' => is_array($question) ? ($question['question_type'] ?? 'unknown') : 'unknown',
                'prompt' => is_array($question) ? ($question['prompt'] ?? '') : '',
                'maximum_marks' => is_array($question) ? ($question['marks'] ?? null) : null,
                'objective_option_key' => $answer?->objective_option_key,
                'theory_text' => $hybrid ? null : $answer?->theory_text,
                'handwriting_strokes' => $hybrid || $answer === null ? [] : ($answer->handwriting_strokes ?? []),
                'awarded_marks' => $mark?->awarded_marks,
                'marking_outcome' => $mark?->outcome,
                'theory_mark' => $theoryMark === null ? [
                    'status' => 'unmarked', 'awarded_marks' => null, 'maximum_marks' => is_array($question) ? ($question['marks'] ?? null) : null,
                    'comments' => null, 'annotations' => [],
                ] : [
                    'status' => $theoryMark->status, 'awarded_marks' => $theoryMark->awarded_marks, 'maximum_marks' => $theoryMark->maximum_marks,
                    'comments' => $theoryMark->comments, 'annotations' => $theoryMark->annotations ?? [],
                ],
            ];
        }

        return Inertia::render('teacher/examinations/Script', [
            'teacher' => $this->teacherProps($teacher),
            'script' => [
                'id' => $attempt->id,
                'title' => $attempt->approvedVersion->snapshot['metadata']['title'] ?? 'Examination script',
                'type' => $attempt->approvedVersion->snapshot['metadata']['examination_type'] ?? null,
                'response_mode' => $hybrid ? 'hybrid' : 'digital',
                'submitted_at' => $attempt->submitted_at?->timezone('Africa/Lagos')->toIso8601String(),
                'submission_reason' => $attempt->submission_reason,
                'student' => [
                    'name' => trim($attempt->studentRecord->first_name.' '.$attempt->studentRecord->last_name),
                    'registration_number' => $attempt->studentRecord->registration_number,
                ],
                'offering' => [
                    'session' => $attempt->schedule->academicOffering->academicSession->name,
                    'grade' => $attempt->schedule->academicOffering->schoolGrade->name,
                    'subject' => $attempt->schedule->academicOffering->subject->name,
                ],
                'marking' => $attempt->markingRun === null ? [
                    'status' => 'pending', 'objective_total' => null, 'objective_question_count' => 0, 'marked_question_count' => 0, 'error_code' => null,
                ] : [
                    'status' => $attempt->markingRun->status,
                    'objective_total' => $attempt->markingRun->objective_total,
                    'objective_question_count' => $attempt->markingRun->objective_question_count,
                    'marked_question_count' => $attempt->markingRun->marked_question_count,
                    'error_code' => $attempt->markingRun->error_code,
                ],
                'questions' => $questionProps,
                'paper_theory' => $hybrid ? [
                    'status' => $paperTheoryStatus,
                    'awarded_marks' => $attempt->paperTheoryAssessment?->awarded_marks,
                    'maximum_marks' => $attempt->paperTheoryAssessment?->theory_maximum,
                    'teacher_comments' => $attempt->paperTheoryAssessment?->teacher_comments,
                    'exception_reason' => $attempt->paperTheoryAssessment?->exception_reason,
                ] : null,
                'problem_reports' => $attempt->problemReports->map(fn ($report): array => [
                    'question_index' => $report->question_index,
                    'category' => $report->category,
                    'explanation' => $report->explanation,
                ])->values(),
            ],
        ]);
    }

    public function saveTheory(Request $request, ExaminationAttempt $attempt, int $questionIndex, ExaminationTheoryMarkingService $service): JsonResponse
    {
        Gate::authorize('markTeacherScript', $attempt);
        $teacher = $this->teacher($request);
        $validated = $request->validate([
            'awarded_marks' => ['nullable', 'numeric', 'min:0'],
            'comments' => ['nullable', 'string', 'max:5000'],
            'annotations' => ['nullable', 'array', 'max:300'],
            'annotations.*' => ['array'],
        ]);
        $mark = $service->saveDraft($attempt->load('approvedVersion'), $questionIndex, $request->user(), $validated);

        return response()->json(['saved' => true, 'mark' => $this->markProps($mark)]);
    }

    public function finalizeTheory(Request $request, ExaminationAttempt $attempt, int $questionIndex, ExaminationTheoryMarkingService $service): JsonResponse
    {
        Gate::authorize('markTeacherScript', $attempt);
        $teacher = $this->teacher($request);
        $mark = $service->finalize($attempt->load('approvedVersion'), $questionIndex, $request->user());

        return response()->json(['finalized' => true, 'mark' => $this->markProps($mark)]);
    }

    public function savePaperTheory(Request $request, ExaminationAttempt $attempt, HybridExaminationService $service): JsonResponse
    {
        Gate::authorize('markTeacherScript', $attempt);
        $validated = $request->validate([
            'status' => ['nullable', 'string'],
            'awarded_marks' => ['nullable', 'numeric', 'min:0'],
            'teacher_comments' => ['nullable', 'string', 'max:5000'],
            'exception_reason' => ['nullable', 'string', 'max:2000'],
        ]);
        $assessment = $service->saveDraft($attempt, $request->user(), $validated);

        return response()->json(['saved' => true, 'paper_theory' => $this->paperProps($assessment)]);
    }

    public function finalizePaperTheory(Request $request, ExaminationAttempt $attempt, HybridExaminationService $service): JsonResponse
    {
        Gate::authorize('markTeacherScript', $attempt);
        $assessment = $service->finalize($attempt, $request->user());

        return response()->json(['finalized' => true, 'paper_theory' => $this->paperProps($assessment)]);
    }

    private function teacher(Request $request): TeacherRecord
    {
        $teacher = TeacherRecord::query()->where('user_id', $request->user()->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->first();
        abort_if($teacher === null, 403, 'An active teacher identity is required.');

        return $teacher;
    }

    /** @return list<int> */
    private function offeringIds(int $teacherId): array
    {
        $ids = [];
        foreach (TeachingAssignment::query()->where('teacher_record_id', $teacherId)->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1)->pluck('academic_offering_id') as $id) {
            $ids[] = (int) $id;
        }

        return $ids;
    }

    /** @return array{first_name:string,full_name:string,email:string} */
    private function teacherProps(TeacherRecord $teacher): array
    {
        return ['first_name' => $teacher->first_name, 'full_name' => trim($teacher->first_name.' '.$teacher->last_name), 'email' => $teacher->email];
    }

    /** @return array<string,mixed> */
    private function scriptSummary(ExaminationAttempt $attempt): array
    {
        $questions = $attempt->approvedVersion->snapshot['questions'] ?? [];
        $theoryCount = 0;
        foreach ($questions as $question) {
            if (is_array($question) && ($question['question_type'] ?? null) === 'theory') {
                $theoryCount++;
            }
        }
        $theoryMarks = $attempt->theoryMarks;
        $theoryFinalized = $theoryMarks->whereIn('status', ['teacher_finalized', 'awaiting_admin_review'])->count();
        $markingRun = $attempt->markingRun;
        $hybrid = app(HybridExaminationService::class)->isHybrid($attempt->approvedVersion);
        $paperTheoryStatus = $attempt->paperTheoryAssessment === null ? ExaminationPaperTheoryAssessment::STATUS_AWAITING_SCRIPT : $attempt->paperTheoryAssessment->status;

        return [
            'id' => $attempt->id,
            'title' => $attempt->approvedVersion->snapshot['metadata']['title'] ?? 'Examination script',
            'subject' => $attempt->schedule->academicOffering->subject->name,
            'grade' => $attempt->schedule->academicOffering->schoolGrade->name,
            'session' => $attempt->schedule->academicOffering->academicSession->name,
            'student' => trim($attempt->studentRecord->first_name.' '.$attempt->studentRecord->last_name),
            'registration_number' => $attempt->studentRecord->registration_number,
            'submitted_at' => $attempt->submitted_at?->timezone('Africa/Lagos')->toIso8601String(),
            'submission_reason' => $attempt->submission_reason,
            'response_mode' => $hybrid ? 'hybrid' : 'digital',
            'marking_status' => $markingRun === null ? 'pending' : $markingRun->status,
            'objective_total' => $markingRun?->objective_total,
            'theory_status' => $hybrid ? $paperTheoryStatus : ($theoryCount === 0 ? 'not_applicable' : ($theoryFinalized === $theoryCount ? 'awaiting_admin_review' : ($theoryMarks->isEmpty() ? 'unmarked' : 'draft_saved'))),
        ];
    }

    /** @return array<string,mixed> */
    private function markProps(ExaminationTheoryMark $mark): array
    {
        return ['status' => $mark->status, 'awarded_marks' => $mark->awarded_marks, 'maximum_marks' => $mark->maximum_marks, 'comments' => $mark->comments, 'annotations' => $mark->annotations ?? []];
    }

    /** @return array<string,mixed> */
    private function paperProps(ExaminationPaperTheoryAssessment $assessment): array
    {
        return ['status' => $assessment->status, 'awarded_marks' => $assessment->awarded_marks, 'maximum_marks' => $assessment->theory_maximum, 'teacher_comments' => $assessment->teacher_comments, 'exception_reason' => $assessment->exception_reason];
    }
}
