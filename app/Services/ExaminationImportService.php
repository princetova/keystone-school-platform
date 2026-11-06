<?php

namespace App\Services;

use App\Models\ExaminationDraft;
use App\Models\ExaminationImportJob;
use App\Models\ExaminationQuestion;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

final class ExaminationImportService
{
    public function __construct(private readonly DocxExaminationParser $parser, private readonly ExaminationDraftService $drafts) {}

    public function import(User $user, ExaminationDraft $draft, UploadedFile $file): ExaminationImportJob
    {
        $sha256 = hash_file('sha256', $file->getRealPath());
        if ($sha256 === false) {
            throw ValidationException::withMessages([
                'document' => 'The uploaded document could not be fingerprinted safely.',
            ]);
        }
        $job = ExaminationImportJob::query()->create([
            'examination_draft_id' => $draft->id,
            'uploaded_by_user_id' => $user->id,
            'original_filename' => mb_substr($file->getClientOriginalName(), 0, 255),
            'file_size' => $file->getSize(),
            'status' => 'processing',
            'stored_path' => '',
            'sha256' => $sha256,
        ]);

        $storedPath = "examination-imports/{$job->id}/source.docx";
        if (! Storage::disk('local')->putFileAs("examination-imports/{$job->id}", $file, 'source.docx')) {
            $job->update(['status' => 'failed', 'errors' => ['The uploaded document could not be stored privately.'], 'processed_at' => now()]);

            return $job;
        }
        $job->update(['stored_path' => $storedPath]);

        try {
            $result = $this->parser->parse(Storage::disk('local')->path($storedPath), $job->id);
            foreach ($result['assets'] as $asset) {
                $job->assets()->create($asset);
            }
            $objectiveCount = collect($result['questions'])->where('question_type', 'objective')->count();
            $theoryCount = collect($result['questions'])->where('question_type', 'theory')->whereNull('parent_number_label')->count();
            $warnings = $result['warnings'];
            if ($objectiveCount !== $draft->expected_objective_count) {
                $warnings[] = "Imported {$objectiveCount} objective questions; the draft expects {$draft->expected_objective_count}.";
            }
            if ($theoryCount !== $draft->expected_theory_count) {
                $warnings[] = "Imported {$theoryCount} top-level theory questions; the draft expects {$draft->expected_theory_count}.";
            }
            $job->update(['status' => $result['errors'] === [] ? ($warnings === [] ? 'parsed' : 'review_required') : 'failed', 'parsed_payload' => ['questions' => $result['questions']], 'warnings' => array_values(array_unique($warnings)), 'errors' => $result['errors'], 'processed_at' => now()]);
        } catch (RuntimeException $exception) {
            $job->update(['status' => 'failed', 'warnings' => [], 'errors' => [$exception->getMessage()], 'processed_at' => now()]);
        }

        return $job->fresh('assets');
    }

    public function confirm(User $user, ExaminationDraft $draft, ExaminationImportJob $job): void
    {
        if ($job->examination_draft_id !== $draft->id) {
            abort(404);
        }
        if ($job->confirmed_at !== null || ! in_array($job->status, ['parsed', 'review_required'], true)) {
            throw ValidationException::withMessages(['import' => 'This import cannot be confirmed. Correct the source document or upload a new copy.']);
        }
        $payload = $job->parsed_payload;
        $questions = is_array($payload) && is_array($payload['questions'] ?? null) ? $payload['questions'] : [];
        if ($questions === []) {
            throw ValidationException::withMessages(['import' => 'No extracted questions are available to confirm.']);
        }

        DB::transaction(function () use ($user, $draft, $job, $questions): void {
            $draft->questions()->delete();
            $parents = [];
            foreach ($questions as $data) {
                if (! is_array($data) || ($data['parent_number_label'] ?? null) !== null) {
                    continue;
                }
                $question = $this->createImportedQuestion($draft, $data, null);
                if ($question->question_type === ExaminationQuestion::TYPE_THEORY) {
                    $parents[$question->number_label] = $question->id;
                }
            }
            foreach ($questions as $data) {
                if (! is_array($data) || ($data['parent_number_label'] ?? null) === null) {
                    continue;
                }
                $parentId = $parents[(string) $data['parent_number_label']] ?? null;
                if ($parentId === null) {
                    throw ValidationException::withMessages(['import' => "Theory subquestion {$data['number_label']} has no imported parent question."]);
                }
                $this->createImportedQuestion($draft, $data, $parentId);
            }
            $job->update(['status' => 'confirmed', 'confirmed_at' => now()]);
            $draft->update(['import_reviewed_at' => now(), 'state' => ExaminationDraft::STATE_DRAFT, 'ready_for_review_at' => null]);
            $this->drafts->recordRevision($draft, $user, 'Reviewed Word import confirmed');
        });
    }

    /** @param array<string,mixed> $data */
    private function createImportedQuestion(ExaminationDraft $draft, array $data, ?int $parentId): ExaminationQuestion
    {
        $sequence = (int) ExaminationQuestion::query()->where('examination_draft_id', $draft->id)->where('parent_question_id', $parentId)->max('sequence') + 1;
        $question = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'parent_question_id' => $parentId, 'question_type' => (string) $data['question_type'], 'sequence' => $sequence, 'number_label' => (string) $data['number_label'], 'prompt' => (string) $data['prompt'], 'marks' => (float) ($data['marks'] ?? 0), 'correct_option_key' => $data['correct_option_key'] ?? null, 'source' => 'word_import', 'import_warning' => $data['import_warning'] ?? null]);
        foreach (array_values(is_array($data['options'] ?? null) ? $data['options'] : []) as $index => $option) {
            if (is_array($option)) {
                $question->options()->create(['option_key' => strtoupper((string) $option['option_key']), 'sequence' => $index + 1, 'content' => (string) $option['content']]);
            }
        }

        return $question;
    }
}
