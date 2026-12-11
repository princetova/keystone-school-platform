<?php

namespace App\Services;

use App\Models\ExaminationApprovedVersion;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationAttemptAnswer;
use App\Models\ExaminationMarkingRun;
use Illuminate\Support\Facades\DB;
use Throwable;

final class ExaminationObjectiveMarkingService
{
    public function mark(ExaminationAttempt $attempt): ExaminationMarkingRun
    {
        return DB::transaction(function () use ($attempt): ExaminationMarkingRun {
            $lockedAttempt = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $run = ExaminationMarkingRun::query()->where('examination_attempt_id', $lockedAttempt->id)->lockForUpdate()->first();

            if ($run?->status === ExaminationMarkingRun::STATUS_COMPLETED) {
                return $run;
            }

            $version = $lockedAttempt->approvedVersion()->lockForUpdate()->firstOrFail();
            $wasFailed = $run?->status === ExaminationMarkingRun::STATUS_FAILED;
            $run ??= ExaminationMarkingRun::query()->create([
                'examination_attempt_id' => $lockedAttempt->id,
                'examination_approved_version_id' => $version->id,
                'status' => ExaminationMarkingRun::STATUS_PENDING,
                'version_content_hash' => $version->content_hash,
                'retry_count' => 0,
                'started_at' => now(),
            ]);

            $run->update([
                'status' => ExaminationMarkingRun::STATUS_PENDING,
                'examination_approved_version_id' => $version->id,
                'version_content_hash' => $version->content_hash,
                'retry_count' => (int) ($run->retry_count ?? 0) + ($wasFailed ? 1 : 0),
                'error_code' => null,
                'error_message' => null,
                'started_at' => now(),
                'completed_at' => null,
            ]);

            try {
                $marks = $this->calculate($lockedAttempt, $version);
                $run->objectiveMarks()->delete();
                $run->objectiveMarks()->createMany($marks['rows']);
                $run->update([
                    'status' => ExaminationMarkingRun::STATUS_COMPLETED,
                    'objective_total' => $marks['total'],
                    'objective_question_count' => $marks['question_count'],
                    'marked_question_count' => $marks['marked_count'],
                    'completed_at' => now(),
                ]);
                $this->event($lockedAttempt, 'objective_marking_completed', [
                    'marking_run_id' => $run->id,
                    'objective_total' => $marks['total'],
                    'objective_question_count' => $marks['question_count'],
                ]);
            } catch (Throwable $exception) {
                $run->objectiveMarks()->delete();
                $run->update([
                    'status' => ExaminationMarkingRun::STATUS_FAILED,
                    'objective_total' => null,
                    'objective_question_count' => 0,
                    'marked_question_count' => 0,
                    'error_code' => 'marking_configuration_error',
                    'error_message' => $this->safeMessage($exception),
                    'completed_at' => null,
                ]);
                $this->event($lockedAttempt, 'objective_marking_failed', [
                    'marking_run_id' => $run->id,
                    'error_code' => 'marking_configuration_error',
                ]);
            }

            return $run->fresh(['objectiveMarks']);
        });
    }

    /** @return array{total:string,question_count:int,marked_count:int,rows:list<array<string,mixed>>} */
    private function calculate(ExaminationAttempt $attempt, ExaminationApprovedVersion $version): array
    {
        if ($attempt->examination_approved_version_id !== $version->id) {
            throw new \RuntimeException('The attempt is not pinned to the scheduled approved examination version.');
        }

        $encoded = json_encode($version->snapshot, JSON_THROW_ON_ERROR);
        if (! hash_equals($version->content_hash, hash('sha256', $encoded))) {
            throw new \RuntimeException('The approved examination version failed integrity verification.');
        }

        $questions = $version->snapshot['questions'] ?? null;
        if (! is_array($questions)) {
            throw new \RuntimeException('The approved examination version has no valid question snapshot.');
        }

        $answers = ExaminationAttemptAnswer::query()
            ->where('examination_attempt_id', $attempt->id)
            ->where('question_type', 'objective')
            ->get()
            ->keyBy('question_index');
        $rows = [];
        $total = 0.0;
        $objectiveCount = 0;
        $markedCount = 0;

        foreach (array_values($questions) as $offset => $question) {
            if (! is_array($question) || ($question['question_type'] ?? null) !== 'objective') {
                continue;
            }
            $objectiveCount++;
            $index = $offset + 1;
            $correct = strtoupper(trim((string) ($question['correct_option_key'] ?? '')));
            $marks = (float) ($question['marks'] ?? -1);
            if ($correct === '' || $marks < 0) {
                throw new \RuntimeException("Objective question {$index} has an invalid answer key or mark allocation.");
            }
            $validKeys = [];
            foreach (is_array($question['options'] ?? null) ? $question['options'] : [] as $option) {
                if (is_array($option) && ($option['option_key'] ?? null) !== null) {
                    $validKeys[] = strtoupper(trim((string) $option['option_key']));
                }
            }
            if (! in_array($correct, $validKeys, true)) {
                throw new \RuntimeException("Objective question {$index} has an answer key outside its approved options.");
            }
            $answer = $answers->get($index);
            if ($answer !== null && $answer->question_type !== 'objective') {
                throw new \RuntimeException("The submitted answer type does not match objective question {$index}.");
            }
            $selected = $answer?->objective_option_key === null ? null : strtoupper(trim($answer->objective_option_key));
            $correctAnswer = $selected !== null && hash_equals($correct, $selected);
            $awarded = $correctAnswer ? $marks : 0.0;
            if ($selected !== null) {
                $markedCount++;
            }
            $total += $awarded;
            $rows[] = [
                'examination_attempt_answer_id' => $answer?->id,
                'question_index' => $index,
                'answer_option_key' => $selected,
                'correct_option_key' => $correct,
                'awarded_marks' => number_format($awarded, 2, '.', ''),
                'maximum_marks' => number_format($marks, 2, '.', ''),
                'outcome' => $selected === null ? 'unanswered' : ($correctAnswer ? 'correct' : 'incorrect'),
            ];
        }

        return [
            'total' => number_format($total, 2, '.', ''),
            'question_count' => $objectiveCount,
            'marked_count' => $markedCount,
            'rows' => $rows,
        ];
    }

    /** @param array<string,mixed> $context */
    private function event(ExaminationAttempt $attempt, string $type, array $context): void
    {
        $attempt->events()->create([
            'event_type' => $type,
            'question_index' => null,
            'context' => $context,
            'created_at' => now(),
        ]);
    }

    private function safeMessage(Throwable $exception): string
    {
        return mb_substr($exception->getMessage() !== '' ? $exception->getMessage() : 'Objective marking could not be completed.', 0, 500);
    }
}
