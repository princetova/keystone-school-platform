<?php

namespace App\Services;

use App\Models\AcademicOffering;
use App\Models\ExaminationDraft;
use App\Models\ExaminationDraftRevision;
use App\Models\ExaminationQuestion;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class ExaminationDraftService
{
    public function activeTeacher(User $user): TeacherRecord
    {
        $teacher = TeacherRecord::query()->where('user_id', $user->id)->whereNotNull('activated_at')->whereNull('deactivated_at')->first();
        if ($teacher === null) {
            abort(403, 'Examination authoring requires an active school-authorized teacher account.');
        }

        return $teacher;
    }

    /** @return Collection<int, AcademicOffering> */
    public function assignedOfferings(User $user)
    {
        $teacher = $this->activeTeacher($user);

        return AcademicOffering::query()->with(['academicSession:id,name,current_marker', 'schoolGrade:id,name,code', 'subject:id,name,code'])
            ->whereHas('teachingAssignments', fn ($query) => $query->where('teacher_record_id', $teacher->id)->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1))
            ->orderBy('academic_session_id')->orderBy('school_grade_id')->orderBy('subject_id')->get();
    }

    public function assertAssigned(User $user, int $offeringId): TeacherRecord
    {
        $teacher = $this->activeTeacher($user);
        if (! TeachingAssignment::query()->where('teacher_record_id', $teacher->id)->where('academic_offering_id', $offeringId)->where('status', TeachingAssignment::STATUS_ASSIGNED)->where('current_marker', 1)->exists()) {
            throw ValidationException::withMessages(['academic_offering_id' => 'Select an offering from your active teaching assignments.']);
        }

        return $teacher;
    }

    /** @param array{academic_offering_id:int, examination_type:string, response_mode:string, title:string, duration_minutes:int, expected_objective_count:int, expected_theory_count:int, expected_total_marks:float|int|string} $data */
    public function create(User $user, array $data): ExaminationDraft
    {
        $teacher = $this->assertAssigned($user, $data['academic_offering_id']);
        $this->validateResponseMode($data['response_mode'], (int) $data['expected_objective_count'], (int) $data['expected_theory_count']);

        return DB::transaction(function () use ($user, $teacher, $data): ExaminationDraft {
            $draft = ExaminationDraft::query()->create($data + ['teacher_record_id' => $teacher->id, 'state' => ExaminationDraft::STATE_DRAFT]);
            $this->recordRevision($draft, $user, 'Draft created');

            return $draft;
        });
    }

    /** @param array{examination_type:string, response_mode:string, title:string, duration_minutes:int, expected_objective_count:int, expected_theory_count:int, expected_total_marks:float|int|string} $data */
    public function updateMetadata(User $user, ExaminationDraft $draft, array $data): void
    {
        $this->validateResponseMode($data['response_mode'], (int) $data['expected_objective_count'], (int) $data['expected_theory_count']);
        DB::transaction(function () use ($user, $draft, $data): void {
            $draft->update($data + ['state' => ExaminationDraft::STATE_DRAFT, 'ready_for_review_at' => null]);
            $this->recordRevision($draft, $user, 'Metadata updated');
        });
    }

    /** @param array{parent_question_id?:int|null, question_type:string, number_label:string, prompt:string, marks:float|int|string, correct_option_key?:string|null, options?:list<array{option_key:string,content:string}>} $data */
    public function addQuestion(User $user, ExaminationDraft $draft, array $data, string $source = 'manual', ?string $warning = null): ExaminationQuestion
    {
        return DB::transaction(function () use ($user, $draft, $data, $source, $warning): ExaminationQuestion {
            $parentId = $data['parent_question_id'] ?? null;
            if ($parentId !== null && ! ExaminationQuestion::query()->whereKey($parentId)->where('examination_draft_id', $draft->id)->where('question_type', ExaminationQuestion::TYPE_THEORY)->exists()) {
                throw ValidationException::withMessages(['parent_question_id' => 'The selected parent theory question is not part of this draft.']);
            }
            $sequence = (int) ExaminationQuestion::query()->where('examination_draft_id', $draft->id)->where('parent_question_id', $parentId)->max('sequence') + 1;
            $question = ExaminationQuestion::query()->create(['examination_draft_id' => $draft->id, 'parent_question_id' => $parentId, 'question_type' => $data['question_type'], 'sequence' => $sequence, 'number_label' => trim($data['number_label']), 'prompt' => trim($data['prompt']), 'marks' => $data['marks'], 'correct_option_key' => isset($data['correct_option_key']) ? strtoupper((string) $data['correct_option_key']) : null, 'source' => $source, 'import_warning' => $warning]);
            foreach ($data['options'] ?? [] as $index => $option) {
                $question->options()->create(['option_key' => strtoupper($option['option_key']), 'sequence' => $index + 1, 'content' => trim($option['content'])]);
            }
            $draft->update(['state' => ExaminationDraft::STATE_DRAFT, 'ready_for_review_at' => null]);
            $this->recordRevision($draft, $user, 'Question added');

            return $question;
        });
    }

    /** @param array{number_label:string, prompt:string, marks:float|int|string, correct_option_key?:string|null, options?:list<array{option_key:string,content:string}>} $data */
    public function updateQuestion(User $user, ExaminationDraft $draft, ExaminationQuestion $question, array $data): void
    {
        if ($question->examination_draft_id !== $draft->id) {
            abort(404);
        }
        DB::transaction(function () use ($user, $draft, $question, $data): void {
            $question->update(['number_label' => trim($data['number_label']), 'prompt' => trim($data['prompt']), 'marks' => $data['marks'], 'correct_option_key' => isset($data['correct_option_key']) ? strtoupper((string) $data['correct_option_key']) : null, 'import_warning' => null]);
            if ($question->question_type === ExaminationQuestion::TYPE_OBJECTIVE) {
                $question->options()->delete();
                foreach ($data['options'] ?? [] as $index => $option) {
                    $question->options()->create(['option_key' => strtoupper($option['option_key']), 'sequence' => $index + 1, 'content' => trim($option['content'])]);
                }
            }
            $draft->update(['state' => ExaminationDraft::STATE_DRAFT, 'ready_for_review_at' => null]);
            $this->recordRevision($draft, $user, 'Question updated');
        });
    }

    public function deleteQuestion(User $user, ExaminationDraft $draft, ExaminationQuestion $question): void
    {
        if ($question->examination_draft_id !== $draft->id) {
            abort(404);
        }
        DB::transaction(function () use ($user, $draft, $question): void {
            $question->delete();
            $this->resequence($draft);
            $draft->update(['state' => ExaminationDraft::STATE_DRAFT, 'ready_for_review_at' => null]);
            $this->recordRevision($draft, $user, 'Question removed');
        });
    }

    /** @param list<int> $questionIds */
    public function reorder(User $user, ExaminationDraft $draft, array $questionIds): void
    {
        $actual = $draft->questions()->whereNull('parent_question_id')->pluck('id')->sort()->values()->all();
        $submitted = collect($questionIds)->sort()->values()->all();
        if ($actual !== $submitted) {
            throw ValidationException::withMessages(['question_ids' => 'The order must contain every top-level question exactly once.']);
        }
        DB::transaction(function () use ($user, $draft, $questionIds): void {
            foreach ($questionIds as $index => $id) {
                ExaminationQuestion::query()->whereKey($id)->where('examination_draft_id', $draft->id)->update(['sequence' => $index + 1]);
            }
            $this->recordRevision($draft, $user, 'Questions reordered');
        });
    }

    /** @return list<string> */
    public function validationErrors(ExaminationDraft $draft): array
    {
        $draft->load('questions.options', 'questions.subquestions');
        $questions = $draft->questions;
        $objective = $questions->whereNull('parent_question_id')->where('question_type', ExaminationQuestion::TYPE_OBJECTIVE);
        $theory = $questions->whereNull('parent_question_id')->where('question_type', ExaminationQuestion::TYPE_THEORY);
        $errors = [];
        if ($objective->count() !== $draft->expected_objective_count) {
            $errors[] = "Expected {$draft->expected_objective_count} objective questions; found {$objective->count()}.";
        }
        if ($theory->count() !== $draft->expected_theory_count) {
            $errors[] = "Expected {$draft->expected_theory_count} theory questions; found {$theory->count()}.";
        }
        foreach ($objective as $question) {
            if ($question->options->count() < 2) {
                $errors[] = "Objective {$question->number_label} needs at least two options.";
            }
            $keys = $question->options->pluck('option_key');
            if ($question->correct_option_key === null) {
                $errors[] = "Objective {$question->number_label} has no correct answer key.";
            } elseif (! $keys->contains($question->correct_option_key)) {
                $errors[] = "Objective {$question->number_label} has a correct key that is not one of its options.";
            }
        }
        foreach ($theory as $question) {
            if ($question->subquestions->isNotEmpty() && (float) $question->marks > 0) {
                $errors[] = "Theory {$question->number_label} has subquestions, so assign marks to its subquestions rather than the parent instruction.";
            }
        }
        $total = $questions->sum(fn (ExaminationQuestion $question): float => (float) $question->marks);
        if (abs($total - (float) $draft->expected_total_marks) > 0.001) {
            $errors[] = 'Question marks total '.number_format($total, 2).' but the draft expects '.number_format((float) $draft->expected_total_marks, 2).'.';
        }
        if ($questions->isEmpty()) {
            $errors[] = 'Add at least one examination question.';
        }

        return $errors;
    }

    public function markReady(User $user, ExaminationDraft $draft): void
    {
        $errors = $this->validationErrors($draft);
        if ($errors !== []) {
            throw ValidationException::withMessages(['examination' => $errors]);
        }
        DB::transaction(function () use ($user, $draft): void {
            $draft->update(['state' => ExaminationDraft::STATE_READY, 'ready_for_review_at' => now()]);
            $this->recordRevision($draft, $user, 'Draft validated for review');
        });
    }

    private function validateResponseMode(string $mode, int $objectiveCount, int $theoryCount): void
    {
        if (! in_array($mode, [ExaminationDraft::RESPONSE_MODE_DIGITAL, ExaminationDraft::RESPONSE_MODE_HYBRID], true)) {
            throw ValidationException::withMessages(['response_mode' => 'Choose a supported examination response mode.']);
        }
        if ($mode === ExaminationDraft::RESPONSE_MODE_HYBRID && ($objectiveCount < 1 || $theoryCount < 1)) {
            throw ValidationException::withMessages(['response_mode' => 'Hybrid examinations require at least one objective and one theory question.']);
        }
    }

    public function submit(User $user, ExaminationDraft $draft): void
    {
        $errors = $this->validationErrors($draft);
        if ($errors !== []) {
            throw ValidationException::withMessages(['examination' => $errors]);
        }
        DB::transaction(function () use ($user, $draft): void {
            $draft->update(['state' => ExaminationDraft::STATE_SUBMITTED, 'submitted_at' => now()]);
            $this->recordRevision($draft, $user, 'Submitted for administrative approval');
        });
    }

    public function recordRevision(ExaminationDraft $draft, User $user, string $reason): void
    {
        $draft->refresh()->load('questions.options');
        $number = $draft->revision_number + 1;
        $snapshot = ['metadata' => $draft->only(['academic_offering_id', 'examination_type', 'response_mode', 'title', 'duration_minutes', 'expected_objective_count', 'expected_theory_count', 'expected_total_marks', 'state']), 'questions' => $draft->questions->map(fn (ExaminationQuestion $question): array => $question->only(['id', 'parent_question_id', 'question_type', 'sequence', 'number_label', 'prompt', 'marks', 'correct_option_key', 'source']) + ['options' => $question->options->map->only(['option_key', 'sequence', 'content'])->values()->all()])->values()->all()];
        $draft->updateQuietly(['revision_number' => $number]);
        ExaminationDraftRevision::query()->create(['examination_draft_id' => $draft->id, 'revision_number' => $number, 'reason' => $reason, 'snapshot' => $snapshot, 'created_by_user_id' => $user->id, 'created_at' => now()]);
    }

    private function resequence(ExaminationDraft $draft): void
    {
        $draft->questions()->whereNull('parent_question_id')->orderBy('sequence')->get()->each(fn (ExaminationQuestion $question, int $index) => $question->updateQuietly(['sequence' => $index + 1]));
    }
}
