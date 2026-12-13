<?php

namespace App\Services;

use App\Models\ExaminationAttempt;
use App\Models\ExaminationAttemptEvent;
use App\Models\ExaminationTheoryMark;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ExaminationTheoryMarkingService
{
    /** @param array{awarded_marks: float|int|string|null, comments?: string|null, annotations?: array<int, array<string, mixed>>|null} $data */
    public function saveDraft(ExaminationAttempt $attempt, int $questionIndex, User $teacher, array $data): ExaminationTheoryMark
    {
        return DB::transaction(function () use ($attempt, $questionIndex, $teacher, $data): ExaminationTheoryMark {
            $question = $this->theoryQuestion($attempt, $questionIndex);
            $mark = ExaminationTheoryMark::query()->where('examination_attempt_id', $attempt->id)->where('question_index', $questionIndex)->lockForUpdate()->first();

            if ($mark?->status === ExaminationTheoryMark::STATUS_FINALIZED || $mark?->status === ExaminationTheoryMark::STATUS_AWAITING_ADMIN) {
                throw ValidationException::withMessages(['mark' => 'This theory question has already been finalized and cannot be silently overwritten.']);
            }

            $awarded = $this->validatedMarks($data['awarded_marks'] ?? null, (float) $question['marks']);
            $mark ??= new ExaminationTheoryMark(['examination_attempt_id' => $attempt->id, 'question_index' => $questionIndex]);
            $mark->fill([
                'examination_attempt_answer_id' => $attempt->answers()->where('question_index', $questionIndex)->value('id'),
                'teacher_user_id' => $teacher->id,
                'maximum_marks' => $question['marks'],
                'awarded_marks' => $awarded,
                'status' => ExaminationTheoryMark::STATUS_DRAFT,
                'comments' => $data['comments'] ?? null,
                'annotations' => $data['annotations'] ?? [],
                'draft_saved_at' => now(),
            ])->save();

            $this->event($attempt, 'theory_mark_draft_saved', $questionIndex, $teacher, ['status' => $mark->status]);

            return $mark->fresh();
        });
    }

    public function finalize(ExaminationAttempt $attempt, int $questionIndex, User $teacher): ExaminationTheoryMark
    {
        return DB::transaction(function () use ($attempt, $questionIndex, $teacher): ExaminationTheoryMark {
            $this->theoryQuestion($attempt, $questionIndex);
            $mark = ExaminationTheoryMark::query()->where('examination_attempt_id', $attempt->id)->where('question_index', $questionIndex)->lockForUpdate()->first();

            if ($mark === null || $mark->awarded_marks === null) {
                throw ValidationException::withMessages(['mark' => 'Save an awarded mark before finalizing this question.']);
            }
            if ($mark->status === ExaminationTheoryMark::STATUS_FINALIZED || $mark->status === ExaminationTheoryMark::STATUS_AWAITING_ADMIN) {
                throw ValidationException::withMessages(['mark' => 'This theory question has already been finalized.']);
            }

            $mark->forceFill(['status' => ExaminationTheoryMark::STATUS_FINALIZED, 'finalized_by_user_id' => $teacher->id, 'finalized_at' => now()])->save();
            $this->event($attempt, 'theory_mark_teacher_finalized', $questionIndex, $teacher, ['awarded_marks' => $mark->awarded_marks]);

            $questionIndexes = [];
            foreach ($attempt->approvedVersion->snapshot['questions'] ?? [] as $index => $question) {
                if (is_array($question) && ($question['question_type'] ?? null) === 'theory') {
                    $questionIndexes[] = $index + 1;
                }
            }
            $finalized = ExaminationTheoryMark::query()->where('examination_attempt_id', $attempt->id)->whereIn('question_index', $questionIndexes)->whereIn('status', [ExaminationTheoryMark::STATUS_FINALIZED, ExaminationTheoryMark::STATUS_AWAITING_ADMIN])->count();
            if (count($questionIndexes) > 0 && $finalized === count($questionIndexes)) {
                ExaminationTheoryMark::query()->where('examination_attempt_id', $attempt->id)->where('status', ExaminationTheoryMark::STATUS_FINALIZED)->update(['status' => ExaminationTheoryMark::STATUS_AWAITING_ADMIN]);
                $this->event($attempt, 'theory_marking_awaiting_admin_review', null, $teacher, ['question_count' => $finalized]);
            }

            return $mark->fresh();
        });
    }

    /** @return array{question_type:string,marks:float|int|string} */
    private function theoryQuestion(ExaminationAttempt $attempt, int $questionIndex): array
    {
        abort_if($attempt->status !== ExaminationAttempt::STATUS_SUBMITTED, 422, 'Only submitted examinations may be marked.');
        abort_if(app(HybridExaminationService::class)->isHybrid($attempt), 422, 'Hybrid examinations use the paper-theory assessment workflow.');
        $question = ($attempt->approvedVersion->snapshot['questions'] ?? [])[$questionIndex - 1] ?? null;
        abort_unless(is_array($question) && ($question['question_type'] ?? null) === 'theory', 422, 'The selected question is not a theory question.');

        return ['question_type' => (string) $question['question_type'], 'marks' => $question['marks'] ?? 0];
    }

    private function validatedMarks(mixed $value, float $maximum): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (! is_numeric($value) || (float) $value < 0 || (float) $value > $maximum) {
            throw ValidationException::withMessages(['awarded_marks' => "Awarded marks must be between 0 and {$maximum}."]);
        }

        return number_format((float) $value, 2, '.', '');
    }

    /** @param array<string, mixed> $context */
    private function event(ExaminationAttempt $attempt, string $type, ?int $questionIndex, User $teacher, array $context): void
    {
        ExaminationAttemptEvent::query()->create([
            'examination_attempt_id' => $attempt->id,
            'event_type' => $type,
            'question_index' => $questionIndex,
            'context' => array_merge($context, ['teacher_user_id' => $teacher->id]),
            'created_at' => now(),
        ]);
    }
}
