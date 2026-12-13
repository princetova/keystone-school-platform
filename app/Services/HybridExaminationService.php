<?php

namespace App\Services;

use App\Models\ExaminationApprovedVersion;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationAttemptEvent;
use App\Models\ExaminationDraft;
use App\Models\ExaminationPaperTheoryAssessment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class HybridExaminationService
{
    public function isHybrid(ExaminationApprovedVersion|ExaminationAttempt $source): bool
    {
        $snapshot = $source instanceof ExaminationAttempt
            ? $source->approvedVersion()->firstOrFail()->snapshot
            : $source->snapshot;

        return ($snapshot['metadata']['response_mode'] ?? ExaminationDraft::RESPONSE_MODE_DIGITAL) === ExaminationDraft::RESPONSE_MODE_HYBRID;
    }

    public function ensureAssessment(ExaminationAttempt $attempt): ExaminationPaperTheoryAssessment
    {
        $version = $attempt->approvedVersion()->firstOrFail();
        if (! $this->isHybrid($version)) {
            throw ValidationException::withMessages(['examination' => 'This examination uses the digital theory workflow.']);
        }

        $maximum = $this->theoryMaximum($version);
        $assessment = ExaminationPaperTheoryAssessment::query()->firstOrCreate(
            ['examination_attempt_id' => $attempt->id],
            ['theory_maximum' => $maximum, 'status' => ExaminationPaperTheoryAssessment::STATUS_AWAITING_SCRIPT],
        );
        if ($this->cents($assessment->theory_maximum) !== $this->cents($maximum)) {
            throw ValidationException::withMessages(['assessment' => 'The paper-theory allocation no longer matches the approved examination version.']);
        }

        return $assessment;
    }

    /** @param array{status?:string,awarded_marks?:float|int|string|null,teacher_comments?:string|null,exception_reason?:string|null} $data */
    public function saveDraft(ExaminationAttempt $attempt, User $teacher, array $data): ExaminationPaperTheoryAssessment
    {
        return DB::transaction(function () use ($attempt, $teacher, $data): ExaminationPaperTheoryAssessment {
            $lockedAttempt = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $assessment = $this->ensureAssessment($lockedAttempt)->fresh();
            if ($lockedAttempt->status !== ExaminationAttempt::STATUS_SUBMITTED) {
                throw ValidationException::withMessages(['assessment' => 'Only a submitted objective attempt may receive paper-theory marks.']);
            }
            if ($assessment->status === ExaminationPaperTheoryAssessment::STATUS_FINALIZED) {
                throw ValidationException::withMessages(['assessment' => 'This paper-theory assessment is finalized and cannot be silently overwritten.']);
            }

            $status = (string) ($data['status'] ?? ExaminationPaperTheoryAssessment::STATUS_IN_PROGRESS);
            $allowed = [ExaminationPaperTheoryAssessment::STATUS_RECEIVED, ExaminationPaperTheoryAssessment::STATUS_IN_PROGRESS, ExaminationPaperTheoryAssessment::STATUS_MARKED, ExaminationPaperTheoryAssessment::STATUS_MISSING];
            if (! in_array($status, $allowed, true)) {
                throw ValidationException::withMessages(['status' => 'Choose a valid paper-theory status.']);
            }
            $awarded = $this->validatedMarks($data['awarded_marks'] ?? null, (string) $assessment->theory_maximum);
            if ($status === ExaminationPaperTheoryAssessment::STATUS_MISSING) {
                if (blank($data['exception_reason'] ?? null)) {
                    throw ValidationException::withMessages(['exception_reason' => 'Describe the missing or disputed paper script.']);
                }
                $awarded = null;
            }

            $attributes = [
                'status' => $status,
                'awarded_marks' => $awarded,
                'teacher_comments' => blank($data['teacher_comments'] ?? null) ? null : trim((string) $data['teacher_comments']),
                'exception_reason' => blank($data['exception_reason'] ?? null) ? null : trim((string) $data['exception_reason']),
                'teacher_user_id' => $teacher->id,
                'draft_saved_at' => now(),
            ];
            if ($status !== ExaminationPaperTheoryAssessment::STATUS_MISSING && $assessment->received_at === null) {
                $attributes += ['received_by_user_id' => $teacher->id, 'received_at' => now()];
            }
            $assessment->fill($attributes)->save();
            $this->event($lockedAttempt, 'paper_theory_draft_saved', $teacher, ['status' => $status, 'awarded_marks' => $awarded]);

            return $assessment->fresh();
        });
    }

    public function finalize(ExaminationAttempt $attempt, User $teacher): ExaminationPaperTheoryAssessment
    {
        return DB::transaction(function () use ($attempt, $teacher): ExaminationPaperTheoryAssessment {
            $lockedAttempt = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            $assessment = $this->ensureAssessment($lockedAttempt)->fresh();
            if ($lockedAttempt->status !== ExaminationAttempt::STATUS_SUBMITTED) {
                throw ValidationException::withMessages(['assessment' => 'Only a submitted objective attempt may be finalized.']);
            }
            if ($assessment->status === ExaminationPaperTheoryAssessment::STATUS_FINALIZED) {
                throw ValidationException::withMessages(['assessment' => 'This paper-theory assessment is already finalized.']);
            }
            if ($assessment->awarded_marks === null || in_array($assessment->status, [ExaminationPaperTheoryAssessment::STATUS_MISSING, ExaminationPaperTheoryAssessment::STATUS_AWAITING_SCRIPT], true)) {
                throw ValidationException::withMessages(['awarded_marks' => 'Enter and save a paper-theory score before finalizing.']);
            }

            $assessment->forceFill(['status' => ExaminationPaperTheoryAssessment::STATUS_FINALIZED, 'finalized_by_user_id' => $teacher->id, 'finalized_at' => now(), 'teacher_user_id' => $assessment->teacher_user_id ?? $teacher->id])->save();
            $this->event($lockedAttempt, 'paper_theory_finalized', $teacher, ['awarded_marks' => $assessment->awarded_marks]);

            return $assessment->fresh();
        });
    }

    public function theoryMaximum(ExaminationApprovedVersion $version): string
    {
        $total = 0;
        foreach ($version->snapshot['questions'] ?? [] as $question) {
            if (is_array($question) && ($question['question_type'] ?? null) === 'theory') {
                $total += $this->cents($question['marks'] ?? 0);
            }
        }

        return number_format($total / 100, 2, '.', '');
    }

    private function validatedMarks(mixed $value, string $maximum): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        if (! is_numeric($value) || $this->cents((string) $value) < 0 || $this->cents((string) $value) > $this->cents($maximum)) {
            throw ValidationException::withMessages(['awarded_marks' => "Awarded marks must be between 0 and {$maximum}."]);
        }

        return number_format($this->cents((string) $value) / 100, 2, '.', '');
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

    /** @param array<string,mixed> $context */
    private function event(ExaminationAttempt $attempt, string $type, User $teacher, array $context): void
    {
        ExaminationAttemptEvent::query()->create(['examination_attempt_id' => $attempt->id, 'event_type' => $type, 'question_index' => null, 'context' => $context + ['teacher_user_id' => $teacher->id], 'created_at' => now()]);
    }
}
