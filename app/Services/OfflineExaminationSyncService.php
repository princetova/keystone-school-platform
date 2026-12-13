<?php

namespace App\Services;

use App\Models\ExaminationAnswerSyncOperation;
use App\Models\ExaminationAttempt;
use App\Models\ExaminationSubmissionIntent;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class OfflineExaminationSyncService
{
    public function __construct(private readonly ExaminationAttemptService $attempts) {}

    /** @return array<string, mixed> */
    public function prepare(ExaminationAttempt $attempt): array
    {
        if ($attempt->status !== ExaminationAttempt::STATUS_IN_PROGRESS) {
            throw ValidationException::withMessages(['attempt' => 'This examination is no longer open for offline preparation.']);
        }

        $attempt->loadMissing(['approvedVersion:id,snapshot,content_hash', 'schedule:id,closes_at']);
        $encoded = json_encode($attempt->approvedVersion->snapshot, JSON_THROW_ON_ERROR);
        if (! hash_equals($attempt->approvedVersion->content_hash, hash('sha256', $encoded))) {
            throw ValidationException::withMessages(['attempt' => 'The approved examination version failed integrity verification.']);
        }

        $approvedQuestions = (array) ($attempt->approvedVersion->snapshot['questions'] ?? []);
        $hybrid = ($attempt->approvedVersion->snapshot['metadata']['response_mode'] ?? 'digital') === 'hybrid';
        $questionIndexes = collect(range(1, count($approvedQuestions)))->filter(function (int $index) use ($approvedQuestions, $hybrid): bool {
            $question = $approvedQuestions[$index - 1] ?? null;

            return ! $hybrid || (is_array($question) && ($question['question_type'] ?? null) === 'objective');
        });
        $questions = $questionIndexes
            ->map(fn (int $index): array => $this->attempts->studentQuestion($attempt, $index))
            ->values()
            ->all();

        return [
            'attempt_id' => $attempt->id,
            'approved_version_id' => $attempt->examination_approved_version_id,
            'deadline_at' => $attempt->deadline_at->toIso8601String(),
            'server_now' => CarbonImmutable::now()->toIso8601String(),
            'questions' => $questions,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $operations
     * @param  array<string, mixed>|null  $submissionIntent
     * @return array{operations:array<int, array<string,mixed>>,submission:array<string,mixed>|null}
     */
    public function synchronize(ExaminationAttempt $attempt, array $operations, ?array $submissionIntent = null): array
    {
        $results = [];
        foreach ($operations as $operation) {
            try {
                $results[] = $this->synchronizeOperation($attempt, $operation);
            } catch (ValidationException $exception) {
                $results[] = [
                    'operation_id' => (string) ($operation['operation_id'] ?? ''),
                    'state' => ExaminationAnswerSyncOperation::STATE_REJECTED,
                    'reason' => collect($exception->errors())->flatten()->first() ?? 'The answer could not be synchronized.',
                ];
            }
        }

        $submission = $submissionIntent === null ? null : $this->resolveSubmission($attempt, $submissionIntent, $results);

        return ['operations' => $results, 'submission' => $submission];
    }

    /**
     * @param  array<string, mixed>  $operation
     * @return array<string, mixed>
     */
    private function synchronizeOperation(ExaminationAttempt $attempt, array $operation): array
    {
        $current = $attempt->fresh();
        if ($current !== null && now()->gte($current->deadline_at)) {
            $this->attempts->finalizeIfExpired($current);
            throw ValidationException::withMessages(['attempt' => 'The examination deadline has passed.']);
        }

        /** @return array<string, mixed> */
        $synchronize = function () use ($attempt, $operation): array {
            $locked = ExaminationAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            if (now()->gte($locked->deadline_at)) {
                return ['_deadline_expired' => true];
            }
            $operationId = (string) ($operation['operation_id'] ?? '');
            $existing = ExaminationAnswerSyncOperation::query()
                ->where('examination_attempt_id', $locked->id)
                ->where('operation_id', $operationId)
                ->first();
            if ($existing !== null) {
                return $this->operationResponse($existing);
            }

            $this->validateOperation($locked, $operation);
            $payload = $this->payload($operation);
            $record = ExaminationAnswerSyncOperation::query()->create([
                'examination_attempt_id' => $locked->id,
                'operation_id' => $operationId,
                'question_index' => (int) $operation['question_index'],
                'client_sequence' => (int) $operation['client_sequence'],
                'payload_hash' => hash('sha256', json_encode($payload, JSON_THROW_ON_ERROR)),
                'state' => ExaminationAnswerSyncOperation::STATE_RECEIVED,
                'created_at' => now(),
            ]);

            try {
                $acknowledgement = $this->attempts->saveAnswer($locked, (int) $operation['question_index'], $payload);
            } catch (ValidationException $exception) {
                $record->update(['state' => ExaminationAnswerSyncOperation::STATE_REJECTED, 'failure_reason' => collect($exception->errors())->flatten()->first()]);
                throw $exception;
            }

            $state = $acknowledgement['stale'] ? ExaminationAnswerSyncOperation::STATE_STALE : ExaminationAnswerSyncOperation::STATE_ACKNOWLEDGED;
            $record->update(['state' => $state, 'server_saved_at' => $acknowledgement['server_saved_at']]);

            return $this->operationResponse($record->fresh(), $acknowledgement);
        };

        $result = DB::transaction($synchronize);
        if (($result['_deadline_expired'] ?? false) === true) {
            $this->attempts->finalizeIfExpired($attempt->fresh() ?? $attempt);
            throw ValidationException::withMessages(['attempt' => 'The examination deadline has passed.']);
        }

        return $result;
    }

    /** @param array<string, mixed> $operation */
    private function validateOperation(ExaminationAttempt $attempt, array $operation): void
    {
        if ($attempt->status !== ExaminationAttempt::STATUS_IN_PROGRESS) {
            throw ValidationException::withMessages(['attempt' => 'This examination has already been submitted.']);
        }
        if (now()->gte($attempt->deadline_at)) {
            throw ValidationException::withMessages(['attempt' => 'The examination deadline has passed.']);
        }
        if ((int) ($operation['approved_version_id'] ?? 0) !== (int) $attempt->examination_approved_version_id) {
            throw ValidationException::withMessages(['version' => 'The saved answer belongs to a different approved examination version.']);
        }
        if (! isset($operation['operation_id']) || ! is_string($operation['operation_id']) || ! preg_match('/^[0-9a-f-]{36}$/i', $operation['operation_id'])) {
            throw ValidationException::withMessages(['operation_id' => 'The synchronization operation identifier is invalid.']);
        }
        if (! isset($operation['question_index']) || ! is_int($operation['question_index']) || $operation['question_index'] < 1) {
            throw ValidationException::withMessages(['question_index' => 'The question reference is invalid.']);
        }
        if (! isset($operation['client_sequence']) || ! is_int($operation['client_sequence']) || $operation['client_sequence'] < 1) {
            throw ValidationException::withMessages(['client_sequence' => 'The local answer sequence is invalid.']);
        }
    }

    /**
     * @param  array<string, mixed>  $operation
     * @return array{client_sequence:int,objective_option_key:string|null,theory_text:string|null,handwriting_strokes:array<int,mixed>|null}
     */
    private function payload(array $operation): array
    {
        return [
            'client_sequence' => (int) $operation['client_sequence'],
            'objective_option_key' => $operation['objective_option_key'] ?? null,
            'theory_text' => $operation['theory_text'] ?? null,
            'handwriting_strokes' => $operation['handwriting_strokes'] ?? null,
        ];
    }

    /**
     * @param  array<string, mixed>|null  $acknowledgement
     * @return array<string, mixed>
     */
    private function operationResponse(ExaminationAnswerSyncOperation $operation, ?array $acknowledgement = null): array
    {
        return [
            'operation_id' => $operation->operation_id,
            'question_index' => $operation->question_index,
            'state' => $operation->state,
            'client_sequence' => $operation->client_sequence,
            'server_saved_at' => $acknowledgement['server_saved_at'] ?? $operation->server_saved_at?->toIso8601String(),
            'server_client_sequence' => $acknowledgement['client_sequence'] ?? $operation->client_sequence,
            'reason' => $operation->failure_reason,
        ];
    }

    /**
     * @param  array<string, mixed>  $intent
     * @param  array<int, array<string, mixed>>  $results
     * @return array<string, mixed>
     */
    private function resolveSubmission(ExaminationAttempt $attempt, array $intent, array $results): array
    {
        $intentId = (string) ($intent['intent_id'] ?? '');
        $existing = ExaminationSubmissionIntent::query()->where('examination_attempt_id', $attempt->id)->first();
        if ($existing?->state === 'accepted') {
            return ['state' => 'confirmed', 'receipt_code' => $existing->receipt_code, 'submitted_at' => $existing->resolved_at?->toIso8601String()];
        }
        if ($existing !== null && $existing->intent_id !== $intentId) {
            return ['state' => 'pending', 'reason' => 'A different submission request is already awaiting reconciliation.'];
        }
        if (! preg_match('/^[0-9a-f-]{36}$/i', $intentId)) {
            return ['state' => 'rejected', 'reason' => 'The submission intent identifier is invalid.'];
        }
        if (collect($results)->contains(fn (array $result): bool => ($result['state'] ?? null) === ExaminationAnswerSyncOperation::STATE_REJECTED)) {
            return ['state' => 'pending', 'reason' => 'Some locally saved answers still require synchronization.'];
        }

        $record = $existing ?? ExaminationSubmissionIntent::query()->create([
            'examination_attempt_id' => $attempt->id,
            'intent_id' => $intentId,
            'state' => 'pending',
            'requested_at' => now(),
        ]);
        $submitted = $this->attempts->submit($attempt);
        $record->update(['state' => 'accepted', 'receipt_code' => $submitted->receipt_code, 'resolved_at' => now()]);

        return ['state' => 'confirmed', 'receipt_code' => $submitted->receipt_code, 'submitted_at' => $submitted->submitted_at?->toIso8601String()];
    }
}
