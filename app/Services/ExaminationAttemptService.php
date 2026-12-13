<?php

namespace App\Services;

use App\Models\ExaminationAttempt;
use App\Models\ExaminationAttemptAnswer;
use App\Models\ExaminationAttemptEvent;
use App\Models\ExaminationQuestionFlag;
use App\Models\ExaminationQuestionProblemReport;
use App\Models\ExaminationSchedule;
use App\Models\ExaminationScheduleEligibility;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ExaminationAttemptService
{
    public function student(User $user): StudentRecord
    {
        $student = StudentRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->first();
        if ($student === null) {
            abort(403, 'A verified activated student account is required.');
        }

        return $student;
    }

    public function start(User $user, ExaminationSchedule $schedule): ExaminationAttempt
    {
        $student = $this->student($user);

        try {
            return DB::transaction(function () use ($student, $schedule): ExaminationAttempt {
                $lockedSchedule = ExaminationSchedule::query()->with('approvedVersion')->lockForUpdate()->findOrFail($schedule->id);
                $existing = ExaminationAttempt::query()->where('examination_schedule_id', $lockedSchedule->id)
                    ->where('student_record_id', $student->id)->lockForUpdate()->first();
                if ($existing !== null) {
                    $this->finalizeLockedIfExpired($existing);

                    return $existing->fresh();
                }

                app(ExaminationApprovalService::class)->refreshEligibility($lockedSchedule);
                $eligible = ExaminationScheduleEligibility::query()->where('examination_schedule_id', $lockedSchedule->id)
                    ->where('student_record_id', $student->id)->where('status', 'eligible')->exists();
                if (! $eligible) {
                    throw ValidationException::withMessages(['examination' => 'Your verified enrollment is not eligible for this examination.']);
                }
                if (now()->lt($lockedSchedule->opens_at)) {
                    throw ValidationException::withMessages(['examination' => 'This examination has not opened yet.']);
                }
                if (now()->gte($lockedSchedule->closes_at)) {
                    throw ValidationException::withMessages(['examination' => 'This examination window has closed.']);
                }

                $version = $lockedSchedule->approvedVersion;
                $encoded = json_encode($version->snapshot, JSON_THROW_ON_ERROR);
                if (! hash_equals($version->content_hash, hash('sha256', $encoded))) {
                    throw ValidationException::withMessages(['examination' => 'The approved examination version failed integrity verification.']);
                }

                $deadline = now()->addMinutes($lockedSchedule->duration_minutes);
                if ($deadline->gt($lockedSchedule->closes_at)) {
                    $deadline = $lockedSchedule->closes_at;
                }
                $attempt = ExaminationAttempt::query()->create([
                    'examination_schedule_id' => $lockedSchedule->id,
                    'examination_approved_version_id' => $version->id,
                    'student_record_id' => $student->id,
                    'status' => ExaminationAttempt::STATUS_IN_PROGRESS,
                    'started_at' => now(),
                    'deadline_at' => $deadline,
                    'last_activity_at' => now(),
                ]);
                if (app(HybridExaminationService::class)->isHybrid($version)) {
                    app(HybridExaminationService::class)->ensureAssessment($attempt);
                }
                $this->event($attempt, 'started', null, ['deadline_at' => $deadline->toIso8601String()]);

                return $attempt;
            });
        } catch (UniqueConstraintViolationException $exception) {
            $existing = ExaminationAttempt::query()
                ->where('examination_schedule_id', $schedule->id)
                ->where('student_record_id', $student->id)
                ->first();
            if ($existing === null) {
                throw $exception;
            }

            return $this->finalizeIfExpired($existing);
        }
    }

    /**
     * @param  array{client_sequence:int,objective_option_key?:string|null,theory_text?:string|null,handwriting_strokes?:array<int, mixed>|null}  $data
     * @return array{stale:bool,client_sequence:int,server_saved_at:string}
     */
    public function saveAnswer(ExaminationAttempt $attempt, int $questionIndex, array $data): array
    {
        return DB::transaction(function () use ($attempt, $questionIndex, $data): array {
            $locked = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $this->assertWritable($locked);
            $question = $this->question($locked, $questionIndex);
            $answer = ExaminationAttemptAnswer::query()->where('examination_attempt_id', $locked->id)
                ->where('question_index', $questionIndex)->lockForUpdate()->first();
            $incomingSequence = (int) $data['client_sequence'];
            if ($answer !== null && $incomingSequence <= $answer->client_sequence) {
                return ['stale' => true, 'client_sequence' => $answer->client_sequence, 'server_saved_at' => $answer->server_saved_at->toIso8601String()];
            }

            $type = $question['question_type'];
            $attributes = [
                'question_type' => $type,
                'objective_option_key' => null,
                'theory_text' => null,
                'handwriting_strokes' => null,
                'client_sequence' => $incomingSequence,
                'server_saved_at' => now(),
            ];
            if ($type === 'objective') {
                $key = strtoupper(trim((string) ($data['objective_option_key'] ?? '')));
                $validKeys = array_map(static fn (array $option): string => strtoupper($option['option_key']), $question['options']);
                if ($key !== '' && ! in_array($key, $validKeys, true)) {
                    throw ValidationException::withMessages(['objective_option_key' => 'Select an option from this approved question.']);
                }
                $attributes['objective_option_key'] = $key === '' ? null : $key;
            } elseif ($type === 'theory') {
                $text = trim((string) ($data['theory_text'] ?? ''));
                if (mb_strlen($text) > 20000) {
                    throw ValidationException::withMessages(['theory_text' => 'Theory answers may not exceed 20,000 characters.']);
                }
                $attributes['theory_text'] = $text === '' ? null : $text;
                $attributes['handwriting_strokes'] = $this->validatedStrokes($data['handwriting_strokes'] ?? []);
            } else {
                throw ValidationException::withMessages(['question' => 'This approved question type is not supported.']);
            }

            $answer = ExaminationAttemptAnswer::query()->updateOrCreate(
                ['examination_attempt_id' => $locked->id, 'question_index' => $questionIndex],
                $attributes,
            );
            $locked->update(['last_activity_at' => now()]);
            $this->event($locked, 'answer_saved', $questionIndex, ['client_sequence' => $incomingSequence]);

            return ['stale' => false, 'client_sequence' => $answer->client_sequence, 'server_saved_at' => $answer->server_saved_at->toIso8601String()];
        });
    }

    public function markForReview(ExaminationAttempt $attempt, int $questionIndex, bool $marked): void
    {
        DB::transaction(function () use ($attempt, $questionIndex, $marked): void {
            $locked = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $this->assertWritable($locked);
            $this->question($locked, $questionIndex);
            ExaminationQuestionFlag::query()->updateOrCreate(
                ['examination_attempt_id' => $locked->id, 'question_index' => $questionIndex],
                ['marked_for_review' => $marked, 'updated_at' => now()],
            );
            $this->event($locked, $marked ? 'marked_for_review' : 'review_mark_removed', $questionIndex, []);
        });
    }

    public function reportProblem(ExaminationAttempt $attempt, int $questionIndex, string $category, ?string $explanation): void
    {
        DB::transaction(function () use ($attempt, $questionIndex, $category, $explanation): void {
            $locked = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $this->assertWritable($locked);
            $this->question($locked, $questionIndex);
            ExaminationQuestionProblemReport::query()->updateOrCreate(
                ['examination_attempt_id' => $locked->id, 'question_index' => $questionIndex],
                ['category' => $category, 'explanation' => trim((string) $explanation) ?: null],
            );
            $this->event($locked, 'question_problem_reported', $questionIndex, ['category' => $category]);
        });
    }

    public function submit(ExaminationAttempt $attempt): ExaminationAttempt
    {
        return DB::transaction(function () use ($attempt): ExaminationAttempt {
            $locked = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            if ($locked->status === ExaminationAttempt::STATUS_SUBMITTED) {
                return $locked;
            }
            if (now()->gte($locked->deadline_at)) {
                $this->finalizeLockedIfExpired($locked);

                return $locked->fresh();
            }

            return $this->finalizeLocked($locked, 'manual');
        });
    }

    public function finalizeIfExpired(ExaminationAttempt $attempt): ExaminationAttempt
    {
        return DB::transaction(function () use ($attempt): ExaminationAttempt {
            $locked = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $this->finalizeLockedIfExpired($locked);

            return $locked->fresh();
        });
    }

    /** @return array{status:string,server_received_at:string} */
    public function heartbeat(ExaminationAttempt $attempt): array
    {
        return DB::transaction(function () use ($attempt): array {
            $locked = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            if ($locked->status === ExaminationAttempt::STATUS_IN_PROGRESS && now()->gte($locked->deadline_at)) {
                $this->finalizeLocked($locked, 'deadline');
                $locked = $locked->fresh();
            } elseif ($locked->status === ExaminationAttempt::STATUS_IN_PROGRESS) {
                $locked->update(['last_activity_at' => now()]);
            }

            return ['status' => (string) $locked->status, 'server_received_at' => now()->toIso8601String()];
        });
    }

    public function finalizeExpiredBatch(): int
    {
        $count = 0;
        ExaminationAttempt::query()->where('status', ExaminationAttempt::STATUS_IN_PROGRESS)
            ->where('deadline_at', '<=', now())->pluck('id')->each(function (int $id) use (&$count): void {
                $this->finalizeIfExpired(ExaminationAttempt::query()->findOrFail($id));
                $count++;
            });

        return $count;
    }

    /** @return array{index:int,question_type:string,number_label:string,prompt:string,options:list<array{option_key:string,content:string}>} */
    public function studentQuestion(ExaminationAttempt $attempt, int $questionIndex): array
    {
        $question = $this->question($attempt, $questionIndex);

        return [
            'index' => $questionIndex,
            'question_type' => (string) $question['question_type'],
            'number_label' => (string) $question['number_label'],
            'prompt' => (string) $question['prompt'],
            'options' => $question['options'],
        ];
    }

    /** @return array{question_type:string,number_label:string,prompt:string,options:list<array{option_key:string,content:string}>} */
    private function question(ExaminationAttempt $attempt, int $questionIndex): array
    {
        $questions = $attempt->approvedVersion()->firstOrFail()->snapshot['questions'] ?? [];
        if ($questionIndex < 1 || ! isset($questions[$questionIndex - 1]) || ! is_array($questions[$questionIndex - 1])) {
            throw ValidationException::withMessages(['question' => 'The question does not belong to this approved examination version.']);
        }
        $question = $questions[$questionIndex - 1];
        if (! is_string($question['question_type'] ?? null) || ! is_string($question['number_label'] ?? null) || ! is_string($question['prompt'] ?? null)) {
            throw ValidationException::withMessages(['question' => 'The approved question data is invalid.']);
        }
        if ($question['question_type'] === 'theory' && app(HybridExaminationService::class)->isHybrid($attempt)) {
            throw ValidationException::withMessages(['question' => 'Theory responses for this hybrid examination must be completed on paper.']);
        }
        $options = [];
        foreach ($question['options'] ?? [] as $option) {
            if (! is_array($option) || ! is_string($option['option_key'] ?? null) || ! is_string($option['content'] ?? null)) {
                throw ValidationException::withMessages(['question' => 'The approved question options are invalid.']);
            }
            $options[] = ['option_key' => $option['option_key'], 'content' => $option['content']];
        }

        return ['question_type' => $question['question_type'], 'number_label' => $question['number_label'], 'prompt' => $question['prompt'], 'options' => $options];
    }

    private function assertWritable(ExaminationAttempt $attempt): void
    {
        if ($attempt->status !== ExaminationAttempt::STATUS_IN_PROGRESS) {
            throw ValidationException::withMessages(['attempt' => 'This examination has already been submitted.']);
        }
        if (now()->gte($attempt->deadline_at)) {
            $this->finalizeLockedIfExpired($attempt);
            throw ValidationException::withMessages(['attempt' => 'The examination deadline has passed. The last server-saved answers were finalized.']);
        }
    }

    private function finalizeLockedIfExpired(ExaminationAttempt $attempt): void
    {
        if ($attempt->status === ExaminationAttempt::STATUS_IN_PROGRESS && now()->gte($attempt->deadline_at)) {
            $this->finalizeLocked($attempt, 'deadline');
        }
    }

    private function finalizeLocked(ExaminationAttempt $attempt, string $reason): ExaminationAttempt
    {
        $attempt->update([
            'status' => ExaminationAttempt::STATUS_SUBMITTED,
            'submitted_at' => now(),
            'submission_reason' => $reason,
            'receipt_code' => $attempt->receipt_code ?? (string) Str::uuid(),
            'last_activity_at' => now(),
        ]);
        app(ExaminationObjectiveMarkingService::class)->mark($attempt);
        $this->event($attempt, $reason === 'deadline' ? 'auto_submitted' : 'submitted', null, ['reason' => $reason]);

        return $attempt;
    }

    /**
     * @param  array<int, mixed>|null  $strokes
     * @return array<int, array{points: array<int, array{x: float, y: float, pressure: float, time: int}>}>|null
     */
    private function validatedStrokes(?array $strokes): ?array
    {
        if ($strokes === null || $strokes === []) {
            return null;
        }
        if (count($strokes) > 500) {
            throw ValidationException::withMessages(['handwriting_strokes' => 'Handwriting may not exceed 500 strokes per answer.']);
        }
        $clean = [];
        $totalPoints = 0;
        foreach ($strokes as $stroke) {
            if (! is_array($stroke) || ! is_array($stroke['points'] ?? null) || count($stroke['points']) > 2000) {
                throw ValidationException::withMessages(['handwriting_strokes' => 'Handwriting stroke data is invalid or too large.']);
            }
            $points = [];
            foreach ($stroke['points'] as $point) {
                if (! is_array($point) || ! is_numeric($point['x'] ?? null) || ! is_numeric($point['y'] ?? null) || ! is_numeric($point['pressure'] ?? null) || ! is_numeric($point['time'] ?? null)) {
                    throw ValidationException::withMessages(['handwriting_strokes' => 'Handwriting point data is invalid.']);
                }
                $x = (float) $point['x'];
                $y = (float) $point['y'];
                $pressure = (float) $point['pressure'];
                if ($x < 0 || $x > 1 || $y < 0 || $y > 1 || $pressure < 0 || $pressure > 1) {
                    throw ValidationException::withMessages(['handwriting_strokes' => 'Handwriting coordinates are outside the writing surface.']);
                }
                $points[] = ['x' => $x, 'y' => $y, 'pressure' => $pressure, 'time' => (int) $point['time']];
                $totalPoints++;
                if ($totalPoints > 20000) {
                    throw ValidationException::withMessages(['handwriting_strokes' => 'Handwriting may not exceed 20,000 points per answer.']);
                }
            }
            $clean[] = ['points' => $points];
        }

        return $clean;
    }

    /** @param array<string, mixed> $context */
    private function event(ExaminationAttempt $attempt, string $type, ?int $questionIndex, array $context): void
    {
        ExaminationAttemptEvent::query()->create(['examination_attempt_id' => $attempt->id, 'event_type' => $type, 'question_index' => $questionIndex, 'context' => $context, 'created_at' => now()]);
    }
}
