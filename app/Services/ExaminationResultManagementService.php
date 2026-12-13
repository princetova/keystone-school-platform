<?php

namespace App\Services;

use App\Models\ExaminationApprovedVersion;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationMarkingRun;
use App\Models\ExaminationPaperTheoryAssessment;
use App\Models\ExaminationResultEvent;
use App\Models\ExaminationResultVersion;
use App\Models\ExaminationTheoryMark;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ExaminationResultManagementService
{
    /**
     * Build a readiness report from the pinned approved paper and finalized
     * marks. No missing mark is treated as zero here.
     *
     * @return array{ready:bool,status:string,issues:list<string>,totals?:array{objective_obtained:string,objective_maximum:string,theory_obtained:string,theory_maximum:string,total_obtained:string,total_maximum:string,percentage:string},snapshot?:array<string,mixed>}
     */
    public function readiness(ExaminationAttempt $attempt): array
    {
        $attempt->loadMissing([
            'approvedVersion',
            'markingRun.objectiveMarks',
            'theoryMarks',
            'flags',
            'problemReports',
            'schedule.academicOffering.academicSession',
            'schedule.academicOffering.schoolGrade',
            'schedule.academicOffering.subject',
            'studentRecord',
        ]);

        $issues = [];
        if ($attempt->status !== ExaminationAttempt::STATUS_SUBMITTED) {
            $issues[] = 'The examination attempt has not been submitted.';
        }

        $version = $attempt->approvedVersion()->first();
        $questions = is_array($version?->snapshot['questions'] ?? null) ? $version->snapshot['questions'] : null;
        if (! $version instanceof ExaminationApprovedVersion || $attempt->examination_approved_version_id !== $version->id) {
            $issues[] = 'The attempt is not pinned to a valid approved examination version.';
        } elseif (! hash_equals($version->content_hash, hash('sha256', json_encode($version->snapshot, JSON_THROW_ON_ERROR)))) {
            $issues[] = 'The approved examination version failed integrity verification.';
        } elseif ($questions === null) {
            $issues[] = 'The approved examination version has no valid question snapshot.';
        }

        $run = $attempt->markingRun;
        if ($run === null || $run->status !== ExaminationMarkingRun::STATUS_COMPLETED) {
            $issues[] = 'Objective marking is not complete.';
        } elseif ($run->examination_approved_version_id !== $attempt->examination_approved_version_id
            || ! hash_equals($run->version_content_hash, $version->content_hash)) {
            $issues[] = 'Objective marks do not match the approved examination version.';
        }

        $objectiveQuestions = [];
        $theoryQuestions = [];
        foreach ($questions ?? [] as $offset => $question) {
            if (! is_array($question) || ! is_numeric($question['marks'] ?? null)) {
                $issues[] = 'The approved question snapshot contains an invalid mark allocation.';

                continue;
            }
            $index = $offset + 1;
            if (($question['question_type'] ?? null) === 'objective') {
                $objectiveQuestions[$index] = (string) $question['marks'];
            } elseif (($question['question_type'] ?? null) === 'theory') {
                $theoryQuestions[$index] = (string) $question['marks'];
            }
        }

        $objectiveMarks = $run?->objectiveMarks?->keyBy('question_index') ?? collect();
        if ($objectiveQuestions !== [] && $objectiveMarks->count() !== count($objectiveQuestions)) {
            $issues[] = 'One or more objective marks are missing.';
        }
        foreach ($objectiveQuestions as $index => $maximum) {
            $mark = $objectiveMarks->get($index);
            if ($mark === null || $this->cents($mark->maximum_marks) !== $this->cents($maximum)) {
                $issues[] = "Objective mark {$index} does not match the approved allocation.";
            }
        }

        $theoryMarks = $attempt->theoryMarks->keyBy('question_index');
        $hybrid = app(HybridExaminationService::class);
        $isHybrid = $version instanceof ExaminationApprovedVersion && $hybrid->isHybrid($version);
        $paperAssessment = null;
        if ($isHybrid) {
            try {
                $paperAssessment = $hybrid->ensureAssessment($attempt);
            } catch (ValidationException $exception) {
                $issues[] = 'The paper-theory assessment could not be validated.';
            }
            if ($paperAssessment === null || $paperAssessment->status !== ExaminationPaperTheoryAssessment::STATUS_FINALIZED || $paperAssessment->awarded_marks === null) {
                $issues[] = 'The paper-theory assessment has not been finalized.';
            } elseif ($this->cents($paperAssessment->theory_maximum) !== $this->sum(array_values($theoryQuestions))) {
                $issues[] = 'Paper-theory marks do not match the approved allocation.';
            }
        } else {
            foreach ($theoryQuestions as $index => $maximum) {
                $mark = $theoryMarks->get($index);
                if ($mark === null || ! in_array($mark->status, [ExaminationTheoryMark::STATUS_FINALIZED, ExaminationTheoryMark::STATUS_AWAITING_ADMIN], true) || $mark->awarded_marks === null) {
                    $issues[] = "Theory question {$index} has not been finalized.";

                    continue;
                }
                if ($this->cents($mark->maximum_marks) !== $this->cents($maximum)) {
                    $issues[] = "Theory mark {$index} does not match the approved allocation.";
                }
            }
        }

        if ($attempt->flags->contains(fn ($flag): bool => (bool) $flag->marked_for_review)) {
            $issues[] = 'The submission contains unresolved question flags.';
        }
        if ($attempt->problemReports->isNotEmpty()) {
            $issues[] = 'The submission contains unresolved examination problem reports.';
        }

        if ($issues !== []) {
            $status = collect($issues)->contains(fn (string $issue): bool => str_contains($issue, 'unresolved') || str_contains($issue, 'invalid') || str_contains($issue, 'match'))
                ? ExaminationResultVersion::STATUS_EXCEPTION
                : ExaminationResultVersion::STATUS_MARKING_IN_PROGRESS;

            return ['ready' => false, 'status' => $status, 'issues' => array_values(array_unique($issues))];
        }

        $objectiveObtained = $this->sum(array_map(fn ($mark): string => (string) $mark->awarded_marks, $objectiveMarks->all()));
        $objectiveMaximum = $this->sum(array_values($objectiveQuestions));
        $theoryObtained = $isHybrid
            ? $this->sum([(string) $paperAssessment->awarded_marks])
            : $this->sum(array_map(fn ($index): string => (string) $theoryMarks->get($index)->awarded_marks, array_keys($theoryQuestions)));
        $theoryMaximum = $this->sum(array_values($theoryQuestions));
        $totalObtained = $objectiveObtained + $theoryObtained;
        $totalMaximum = $objectiveMaximum + $theoryMaximum;
        $percentage = $this->percentage($totalObtained, $totalMaximum);

        $snapshot = [
            'metadata' => [
                'title' => $version->snapshot['metadata']['title'] ?? 'Examination result',
                'examination_type' => $version->snapshot['metadata']['examination_type'] ?? null,
                'session' => $attempt->schedule->academicOffering->academicSession->name,
                'grade' => $attempt->schedule->academicOffering->schoolGrade->name,
                'subject' => $attempt->schedule->academicOffering->subject->name,
                'submitted_at' => $attempt->submitted_at?->toIso8601String(),
            ],
            'sections' => [
                'objective' => ['obtained' => $this->decimal($objectiveObtained), 'maximum' => $this->decimal($objectiveMaximum)],
                'theory' => ['obtained' => $this->decimal($theoryObtained), 'maximum' => $this->decimal($theoryMaximum)],
            ],
            'questions' => [
                'objective' => $objectiveMarks->sortKeys()->map(fn ($mark): array => [
                    'question_index' => (int) $mark->question_index,
                    'awarded_marks' => (string) $mark->awarded_marks,
                    'maximum_marks' => (string) $mark->maximum_marks,
                    'outcome' => $mark->outcome,
                ])->values()->all(),
                'theory' => $isHybrid
                    ? [['awarded_marks' => (string) $paperAssessment->awarded_marks, 'maximum_marks' => (string) $paperAssessment->theory_maximum, 'status' => ExaminationPaperTheoryAssessment::STATUS_FINALIZED]]
                    : collect(array_keys($theoryQuestions))->map(fn (int $index): array => [
                        'question_index' => $index,
                        'awarded_marks' => (string) $theoryMarks->get($index)->awarded_marks,
                        'maximum_marks' => (string) $theoryMarks->get($index)->maximum_marks,
                    ])->values()->all(),
            ],
        ];

        return [
            'ready' => true,
            'status' => ExaminationResultVersion::STATUS_AWAITING_ADMIN_REVIEW,
            'issues' => [],
            'totals' => [
                'objective_obtained' => $this->decimal($objectiveObtained),
                'objective_maximum' => $this->decimal($objectiveMaximum),
                'theory_obtained' => $this->decimal($theoryObtained),
                'theory_maximum' => $this->decimal($theoryMaximum),
                'total_obtained' => $this->decimal($totalObtained),
                'total_maximum' => $this->decimal($totalMaximum),
                'percentage' => $percentage,
            ],
            'snapshot' => $snapshot,
        ];
    }

    public function ensureVersion(ExaminationAttempt $attempt, ?User $actor = null): ?ExaminationResultVersion
    {
        return DB::transaction(function () use ($attempt, $actor): ?ExaminationResultVersion {
            $locked = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $existing = $locked->resultVersions()->first();
            if ($existing !== null) {
                return $existing;
            }

            $readiness = $this->readiness($locked);
            if (! $readiness['ready']) {
                return null;
            }

            $snapshot = $readiness['snapshot'] ?? throw new \RuntimeException('A ready result did not include a snapshot.');
            $totals = $readiness['totals'] ?? throw new \RuntimeException('A ready result did not include totals.');
            $result = ExaminationResultVersion::query()->create([
                'examination_attempt_id' => $locked->id,
                'student_record_id' => $locked->student_record_id,
                'examination_schedule_id' => $locked->examination_schedule_id,
                'examination_approved_version_id' => $locked->examination_approved_version_id,
                'version_number' => 1,
                'status' => ExaminationResultVersion::STATUS_AWAITING_ADMIN_REVIEW,
                ...$totals,
                'snapshot' => $snapshot,
                'snapshot_hash' => hash('sha256', json_encode($snapshot, JSON_THROW_ON_ERROR)),
                'created_by_user_id' => $actor?->id,
            ]);
            $this->event($result, 'result_version_created', null, ExaminationResultVersion::STATUS_AWAITING_ADMIN_REVIEW, $actor, ['readiness' => 'complete']);

            return $result->fresh();
        });
    }

    public function transition(ExaminationResultVersion $result, string $status, User $actor, ?string $reason = null): ExaminationResultVersion
    {
        return DB::transaction(function () use ($result, $status, $actor, $reason): ExaminationResultVersion {
            $locked = ExaminationResultVersion::query()->lockForUpdate()->findOrFail($result->id);
            $from = $locked->status;
            $allowed = [
                ExaminationResultVersion::STATUS_AWAITING_ADMIN_REVIEW => [ExaminationResultVersion::STATUS_APPROVED, ExaminationResultVersion::STATUS_RETURNED, ExaminationResultVersion::STATUS_WITHHELD],
                ExaminationResultVersion::STATUS_APPROVED => [ExaminationResultVersion::STATUS_PUBLISHED, ExaminationResultVersion::STATUS_WITHHELD, ExaminationResultVersion::STATUS_RETURNED],
            ];
            if (! in_array($status, $allowed[$from] ?? [], true)) {
                throw ValidationException::withMessages(['result' => "A result in {$from} cannot transition to {$status}."]);
            }
            if (in_array($status, [ExaminationResultVersion::STATUS_RETURNED, ExaminationResultVersion::STATUS_WITHHELD], true) && blank($reason)) {
                throw ValidationException::withMessages(['reason' => 'A reason is required for returned or withheld results.']);
            }
            if ($status === ExaminationResultVersion::STATUS_PUBLISHED && $locked->published_at !== null) {
                throw ValidationException::withMessages(['result' => 'This result has already been published.']);
            }

            $attributes = ['status' => $status, 'decision_reason' => $reason ?: $locked->decision_reason];
            if ($status === ExaminationResultVersion::STATUS_APPROVED) {
                $attributes += ['approved_by_user_id' => $actor->id, 'approved_at' => now()];
            }
            if ($status === ExaminationResultVersion::STATUS_PUBLISHED) {
                $attributes += ['published_by_user_id' => $actor->id, 'published_at' => now()];
            }
            $locked->update($attributes);
            $this->event($locked, 'result_status_changed', $from, $status, $actor, ['reason' => $reason]);

            return $locked->fresh();
        });
    }

    /** @param array<string,mixed> $context */
    private function event(ExaminationResultVersion $result, string $type, ?string $from, ?string $to, ?User $actor, array $context): void
    {
        ExaminationResultEvent::query()->create([
            'examination_result_version_id' => $result->id,
            'actor_user_id' => $actor?->id,
            'event_type' => $type,
            'from_status' => $from,
            'to_status' => $to,
            'context' => $context,
            'created_at' => now(),
        ]);
    }

    private function cents(mixed $value): int
    {
        $value = is_float($value) ? number_format($value, 2, '.', '') : (string) $value;
        $negative = str_starts_with($value, '-');
        $value = ltrim($value, '+-');
        [$whole, $fraction] = array_pad(explode('.', $value, 2), 2, '0');
        $cents = ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');

        return $negative ? -$cents : $cents;
    }

    /** @param array<string> $values */
    private function sum(array $values): int
    {
        return array_sum(array_map(fn (string $value): int => $this->cents($value), $values));
    }

    private function decimal(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }

    private function percentage(int $obtained, int $maximum): string
    {
        if ($maximum <= 0) {
            return '0.00';
        }

        $basisPoints = intdiv(($obtained * 10000) + intdiv($maximum, 2), $maximum);

        return number_format($basisPoints / 100, 2, '.', '');
    }
}
