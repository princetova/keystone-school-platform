<?php

namespace App\Services;

use App\Models\PracticeAttempt;
use App\Models\PracticeAttemptQuestion;
use App\Models\PracticeQuestion;
use App\Models\PracticeQuestionVersion;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class PracticeCentreService
{
    public function __construct(private readonly StudentAcademicWorkspaceService $academics) {}

    public function manage(User $user): void
    {
        Gate::forUser($user)->authorize('manage-practice-questions');
    }

    public function publisher(User $user): void
    {
        Gate::forUser($user)->authorize('publish-practice-questions');
    }

    /** @return array{student:StudentRecord,enrollment:StudentEnrollment|null,subject_ids:list<int>} */
    public function studentContext(User $user): array
    {
        $context = $this->academics->resolve($user);
        $enrollment = $context['enrollment'];
        $subjectIds = $enrollment === null
            ? []
            : array_values($this->academics->offerings($enrollment)->pluck('subject_id')->map(fn ($id): int => (int) $id)->values()->all());

        return ['student' => $context['record'], 'enrollment' => $enrollment, 'subject_ids' => $subjectIds];
    }

    /**
     * @param  array<string,mixed>  $filters
     * @return array<string,mixed>
     */
    public function catalogue(User $user, array $filters = []): array
    {
        $context = $this->studentContext($user);
        $enrollment = $context['enrollment'];
        $query = PracticeQuestion::query()->published()->with(['schoolGrade:id,name', 'subject:id,name,code', 'currentVersion']);

        if ($enrollment === null || $context['subject_ids'] === []) {
            return ['data' => [], 'links' => [], 'total' => 0, 'current_page' => 1, 'last_page' => 1];
        }

        $query->where('school_grade_id', $enrollment->school_grade_id)->whereIn('subject_id', $context['subject_ids']);
        $this->applyFilters($query, $filters);
        $paginator = $query->latest('published_at')->paginate(12)->withQueryString();
        $payload = $paginator->toArray();
        $payload['data'] = $paginator->getCollection()->map(fn (PracticeQuestion $question): array => $this->questionSummary($question))->values()->all();

        return $payload;
    }

    /** @return array<string,mixed> */
    public function filterOptions(User $user): array
    {
        $context = $this->studentContext($user);
        $enrollment = $context['enrollment'];
        if ($enrollment === null || $context['subject_ids'] === []) {
            return ['grade' => null, 'subjects' => [], 'topics' => [], 'collections' => []];
        }

        $base = PracticeQuestion::query()->published()->where('school_grade_id', $enrollment->school_grade_id)->whereIn('subject_id', $context['subject_ids']);

        return [
            'grade' => ['id' => $enrollment->school_grade_id, 'name' => $enrollment->schoolGrade->name],
            'subjects' => $this->academics->offerings($enrollment)->map(fn ($offering): array => ['id' => $offering->subject->id, 'name' => $offering->subject->name, 'code' => $offering->subject->code])->values()->all(),
            'topics' => (clone $base)->distinct()->orderBy('topic')->pluck('topic')->values()->all(),
            'collections' => (clone $base)->distinct()->orderBy('collection_name')->pluck('collection_name')->values()->all(),
            'difficulties' => ['easy', 'medium', 'hard'],
        ];
    }

    /** @param array<string,mixed> $filters */
    public function start(User $user, array $filters): PracticeAttempt
    {
        $context = $this->studentContext($user);
        $enrollment = $context['enrollment'];
        if ($enrollment === null) {
            throw ValidationException::withMessages(['practice' => 'A current verified enrollment is required to practise.']);
        }
        $subjectId = (int) $filters['subject_id'];
        if (! in_array($subjectId, $context['subject_ids'], true)) {
            throw ValidationException::withMessages(['subject_id' => 'This subject is not part of your current verified enrollment.']);
        }
        $query = PracticeQuestion::query()->published()
            ->with('currentVersion.options')
            ->where('school_grade_id', $enrollment->school_grade_id)
            ->where('subject_id', $subjectId);
        $this->applyFilters($query, $filters);
        $count = (int) $filters['question_count'];
        $questions = $query->inRandomOrder()->limit($count)->get();
        if ($questions->count() < $count) {
            throw ValidationException::withMessages(['question_count' => "Only {$questions->count()} approved question(s) match this practice selection."]);
        }

        return DB::transaction(function () use ($user, $context, $enrollment, $questions, $filters): PracticeAttempt {
            $attempt = PracticeAttempt::query()->create([
                'student_record_id' => $context['student']->id,
                'school_grade_id' => $enrollment->school_grade_id,
                'subject_id' => (int) $filters['subject_id'],
                'mode' => PracticeAttempt::MODE_PRACTICE,
                'topic' => blank($filters['topic'] ?? null) ? null : trim((string) $filters['topic']),
                'collection_name' => blank($filters['collection_name'] ?? null) ? null : trim((string) $filters['collection_name']),
                'status' => PracticeAttempt::STATUS_IN_PROGRESS,
                'question_count' => $questions->count(),
                'started_at' => now(),
            ]);
            foreach ($questions->values() as $index => $question) {
                $version = $question->currentVersion;
                $keys = $version->options->pluck('option_key')->map(fn ($key): string => (string) $key)->all();
                shuffle($keys);
                $attempt->questions()->create([
                    'practice_question_id' => $question->id,
                    'practice_question_version_id' => $version->id,
                    'sequence' => $index + 1,
                    'option_order' => $keys,
                ]);
            }
            $this->attemptEvent($attempt, $user, 'started', ['question_count' => $questions->count()]);

            return $attempt;
        });
    }

    public function answer(User $user, PracticeAttempt $attempt, PracticeAttemptQuestion $attemptQuestion, string $optionKey): PracticeAttempt
    {
        $this->assertOwnedAttempt($user, $attempt);

        return DB::transaction(function () use ($attempt, $attemptQuestion, $optionKey, $user): PracticeAttempt {
            $locked = PracticeAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            if ($locked->status !== PracticeAttempt::STATUS_IN_PROGRESS) {
                throw ValidationException::withMessages(['attempt' => 'This practice session has already been submitted.']);
            }
            if ($locked->deadline_at !== null && now()->greaterThanOrEqualTo($locked->deadline_at)) {
                $this->finalizeLocked($locked, $user, PracticeAttempt::STATUS_EXPIRED);

                return $locked->refresh();
            }
            abort_unless($attemptQuestion->practice_attempt_id === $locked->id, 404);
            $item = PracticeAttemptQuestion::query()->with('version.options')->lockForUpdate()->findOrFail($attemptQuestion->id);
            $key = strtoupper(trim($optionKey));
            $validKeys = $item->version->options->pluck('option_key')->map(fn ($value): string => strtoupper((string) $value))->all();
            if (! in_array($key, $validKeys, true)) {
                throw ValidationException::withMessages(['option_key' => 'Choose one of the available options.']);
            }
            $item->update(['selected_option_key' => $key, 'answered_at' => now()]);
            $locked->update(['answered_count' => $locked->questions()->whereNotNull('selected_option_key')->count()]);
            $this->attemptEvent($locked, $user, 'answer_saved', ['question_id' => $item->id]);

            return $locked->refresh();
        });
    }

    public function submit(User $user, PracticeAttempt $attempt): PracticeAttempt
    {
        $this->assertOwnedAttempt($user, $attempt);

        return DB::transaction(function () use ($attempt, $user): PracticeAttempt {
            $locked = PracticeAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            if (in_array($locked->status, [PracticeAttempt::STATUS_SUBMITTED, PracticeAttempt::STATUS_EXPIRED], true)) {
                return $locked->fresh(['subject', 'schoolGrade', 'questions.version.options']);
            }
            $status = $locked->deadline_at !== null && now()->greaterThanOrEqualTo($locked->deadline_at)
                ? PracticeAttempt::STATUS_EXPIRED
                : PracticeAttempt::STATUS_SUBMITTED;
            $this->finalizeLocked($locked, $user, $status);

            return $locked->fresh(['subject', 'schoolGrade', 'questions.version.options']);
        });
    }

    public function markForReview(User $user, PracticeAttempt $attempt, PracticeAttemptQuestion $attemptQuestion, bool $marked): PracticeAttemptQuestion
    {
        $this->assertOwnedAttempt($user, $attempt);

        return DB::transaction(function () use ($attempt, $attemptQuestion, $marked, $user): PracticeAttemptQuestion {
            $locked = PracticeAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            if ($locked->status !== PracticeAttempt::STATUS_IN_PROGRESS) {
                throw ValidationException::withMessages(['attempt' => 'This quiz is no longer active.']);
            }
            if ($locked->deadline_at !== null && now()->greaterThanOrEqualTo($locked->deadline_at)) {
                throw ValidationException::withMessages(['attempt' => 'The quiz deadline has passed.']);
            }
            abort_unless($attemptQuestion->practice_attempt_id === $locked->id, 404);
            $item = PracticeAttemptQuestion::query()->lockForUpdate()->findOrFail($attemptQuestion->id);
            $item->update(['marked_for_review' => $marked]);
            $this->attemptEvent($locked, $user, 'review_marked', ['question_id' => $item->id, 'marked' => $marked]);

            return $item->refresh();
        });
    }

    /** @return array<string,mixed> */
    public function attemptPayload(PracticeAttempt $attempt): array
    {
        $submitted = in_array($attempt->status, [PracticeAttempt::STATUS_SUBMITTED, PracticeAttempt::STATUS_EXPIRED], true);

        return [
            'id' => $attempt->id,
            'mode' => $attempt->mode,
            'status' => $attempt->status,
            'subject' => $attempt->subject->name,
            'grade' => $attempt->schoolGrade->name,
            'topic' => $attempt->topic,
            'collection_name' => $attempt->collection_name,
            'question_count' => $attempt->question_count,
            'duration_seconds' => $attempt->duration_seconds,
            'answered_count' => $attempt->answered_count,
            'correct_count' => $attempt->correct_count,
            'score_percent' => $attempt->score_percent === null ? null : (float) $attempt->score_percent,
            'started_at' => $attempt->started_at->toIso8601String(),
            'deadline_at' => $attempt->deadline_at?->toIso8601String(),
            'submitted_at' => $attempt->submitted_at?->toIso8601String(),
            'expired_at' => $attempt->expired_at?->toIso8601String(),
            'questions' => $attempt->questions->map(function (PracticeAttemptQuestion $item) use ($submitted): array {
                $options = $item->version->options->keyBy('option_key');
                $ordered = collect($item->option_order)->map(fn ($key) => $options->get((string) $key))->filter();
                $payload = [
                    'id' => $item->id,
                    'sequence' => $item->sequence,
                    'prompt' => $item->version->prompt,
                    'options' => $ordered->map(fn ($option): array => ['option_key' => $option->option_key, 'content' => $option->content])->values()->all(),
                    'selected_option_key' => $item->selected_option_key,
                    'marked_for_review' => $item->marked_for_review,
                ];
                if ($submitted) {
                    $payload['correct_option_key'] = $item->version->correct_option_key;
                    $payload['explanation'] = $item->version->explanation;
                    $payload['is_correct'] = $item->is_correct;
                }

                return $payload;
            })->values()->all(),
        ];
    }

    /** @return array<string,mixed> */
    public function history(User $user): array
    {
        $student = $this->studentContext($user)['student'];
        $attempts = PracticeAttempt::query()->with(['subject:id,name', 'schoolGrade:id,name'])->where('student_record_id', $student->id)->where('mode', PracticeAttempt::MODE_PRACTICE)->where('status', PracticeAttempt::STATUS_SUBMITTED)->latest('submitted_at')->paginate(10)->withQueryString();
        $payload = $attempts->toArray();
        $payload['data'] = $attempts->getCollection()->map(fn (PracticeAttempt $attempt): array => [
            'id' => $attempt->id, 'subject' => $attempt->subject->name, 'grade' => $attempt->schoolGrade->name,
            'topic' => $attempt->topic, 'collection_name' => $attempt->collection_name,
            'score_percent' => (float) $attempt->score_percent, 'correct_count' => $attempt->correct_count,
            'question_count' => $attempt->question_count, 'submitted_at' => $attempt->submitted_at?->toIso8601String(),
        ])->values()->all();

        return $payload;
    }

    private function finalizeLocked(PracticeAttempt $locked, User $user, string $status): void
    {
        $items = PracticeAttemptQuestion::query()->with('version.options')->where('practice_attempt_id', $locked->id)->lockForUpdate()->get();
        $answered = 0;
        $correct = 0;
        foreach ($items as $item) {
            $selected = $item->selected_option_key;
            $isCorrect = $selected !== null && strtoupper($selected) === strtoupper($item->version->correct_option_key);
            if ($selected !== null) {
                $answered++;
            }
            if ($isCorrect) {
                $correct++;
            }
            $item->update(['is_correct' => $isCorrect]);
        }
        $score = $locked->question_count > 0 ? round(($correct / $locked->question_count) * 100, 2) : 0;
        $updates = ['status' => $status, 'answered_count' => $answered, 'correct_count' => $correct, 'score_percent' => $score, 'submitted_at' => now()];
        if ($status === PracticeAttempt::STATUS_EXPIRED) {
            $updates['expired_at'] = now();
        }
        $locked->update($updates);
        $this->attemptEvent($locked, $user, $status === PracticeAttempt::STATUS_EXPIRED ? 'expired' : 'submitted', ['correct_count' => $correct, 'score_percent' => $score]);
    }

    /** @param array<string,mixed> $data */
    public function createQuestion(User $actor, array $data): PracticeQuestion
    {
        $this->manage($actor);

        return DB::transaction(function () use ($actor, $data): PracticeQuestion {
            $question = PracticeQuestion::query()->create($this->questionFields($actor, $data) + ['status' => PracticeQuestion::STATUS_DRAFT, 'created_by_user_id' => $actor->id, 'updated_by_user_id' => $actor->id]);
            $version = $this->createVersion($question, $actor, $data, 1);
            $this->questionEvent($question, $actor, 'created', null, PracticeQuestion::STATUS_DRAFT, $version->version_number);

            return $question->refresh();
        });
    }

    /** @param array<string,mixed> $data */
    public function updateQuestion(PracticeQuestion $question, User $actor, array $data): PracticeQuestion
    {
        $this->manage($actor);
        if (in_array($question->status, [PracticeQuestion::STATUS_PUBLISHED, PracticeQuestion::STATUS_ARCHIVED], true)) {
            throw ValidationException::withMessages(['question' => 'Published and archived questions are locked; create a new question for a new version.']);
        }

        return DB::transaction(function () use ($question, $actor, $data): PracticeQuestion {
            $question->update($this->questionFields($actor, $data) + ['status' => PracticeQuestion::STATUS_DRAFT, 'reviewed_by_user_id' => null]);
            $version = $this->createVersion($question, $actor, $data, ((int) $question->versions()->max('version_number')) + 1);
            $this->questionEvent($question, $actor, 'updated', PracticeQuestion::STATUS_DRAFT, PracticeQuestion::STATUS_DRAFT, $version->version_number);

            return $question->refresh();
        });
    }

    public function submitReview(PracticeQuestion $question, User $actor): PracticeQuestion
    {
        $this->manage($actor);
        $this->assertReady($question);
        $from = $question->status;
        $question->update(['status' => PracticeQuestion::STATUS_REVIEW, 'updated_by_user_id' => $actor->id, 'reviewed_by_user_id' => null]);
        $this->questionEvent($question, $actor, 'submitted_for_review', $from, PracticeQuestion::STATUS_REVIEW, $question->currentVersion()->value('version_number'));

        return $question->refresh();
    }

    public function publish(PracticeQuestion $question, User $actor): PracticeQuestion
    {
        $this->publisher($actor);
        if ($question->status !== PracticeQuestion::STATUS_REVIEW) {
            throw ValidationException::withMessages(['question' => 'Only a question in review can be published.']);
        }
        $this->assertReady($question);
        $from = $question->status;
        $question->update(['status' => PracticeQuestion::STATUS_PUBLISHED, 'published_at' => now(), 'published_by_user_id' => $actor->id, 'reviewed_by_user_id' => $actor->id, 'updated_by_user_id' => $actor->id]);
        $this->questionEvent($question, $actor, 'published', $from, PracticeQuestion::STATUS_PUBLISHED, $question->currentVersion()->value('version_number'));

        return $question->refresh();
    }

    public function archive(PracticeQuestion $question, User $actor): PracticeQuestion
    {
        $this->publisher($actor);
        if ($question->status === PracticeQuestion::STATUS_ARCHIVED) {
            return $question;
        }
        $from = $question->status;
        $question->update(['status' => PracticeQuestion::STATUS_ARCHIVED, 'archived_at' => now(), 'updated_by_user_id' => $actor->id]);
        $this->questionEvent($question, $actor, 'archived', $from, PracticeQuestion::STATUS_ARCHIVED, $question->currentVersion()->value('version_number'));

        return $question->refresh();
    }

    /**
     * @param  Builder<PracticeQuestion>  $query
     * @param  array<string,mixed>  $filters
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        if (filled($filters['subject_id'] ?? null)) {
            $query->where('subject_id', (int) $filters['subject_id']);
        }
        if (filled($filters['topic'] ?? null)) {
            $query->where('topic', trim((string) $filters['topic']));
        }
        if (filled($filters['difficulty'] ?? null)) {
            $query->where('difficulty', trim((string) $filters['difficulty']));
        }
        if (filled($filters['collection_name'] ?? null)) {
            $query->where('collection_name', trim((string) $filters['collection_name']));
        }
        if (filled($filters['search'] ?? null)) {
            $term = trim((string) $filters['search']);
            $query->where(function ($nested) use ($term): void {
                $nested->where('topic', 'like', "%{$term}%")->orWhere('collection_name', 'like', "%{$term}%")->orWhereHas('currentVersion', fn ($version) => $version->where('prompt', 'like', "%{$term}%"));
            });
        }
    }

    /** @return array<string,mixed> */
    private function questionSummary(PracticeQuestion $question): array
    {
        return [
            'id' => $question->id, 'grade' => $question->schoolGrade->name, 'subject' => $question->subject->name,
            'topic' => $question->topic, 'difficulty' => $question->difficulty, 'question_type' => $question->question_type,
            'collection_name' => $question->collection_name, 'source_label' => $question->source_label,
            'version_number' => $question->currentVersion->version_number,
            'prompt_preview' => Str::limit(trim($question->currentVersion->prompt), 180),
        ];
    }

    /**
     * @param  array<string,mixed>  $data
     * @return array<string,mixed>
     */
    private function questionFields(User $actor, array $data): array
    {
        $sourceType = (string) $data['source_type'];
        $rights = filter_var($data['rights_verified'], FILTER_VALIDATE_BOOLEAN);
        if ($sourceType === PracticeQuestion::SOURCE_KEYSTONE) {
            $sourceLabel = 'KEYSTONE PRACTICE QUESTIONS';
        } else {
            $sourceLabel = trim((string) $data['source_label']);
            if (blank($data['source_reference'] ?? null)) {
                throw ValidationException::withMessages(['source_reference' => 'Verified past questions need a provenance reference.']);
            }
        }

        return [
            'school_grade_id' => (int) $data['school_grade_id'], 'subject_id' => (int) $data['subject_id'],
            'topic' => trim((string) $data['topic']), 'difficulty' => trim((string) $data['difficulty']),
            'question_type' => PracticeQuestion::TYPE_OBJECTIVE, 'collection_name' => trim((string) $data['collection_name']),
            'source_type' => $sourceType, 'source_label' => $sourceLabel,
            'source_reference' => blank($data['source_reference'] ?? null) ? null : trim((string) $data['source_reference']),
            'rights_verified_at' => $rights ? now() : null, 'rights_verified_by_user_id' => $rights ? $actor->id : null,
        ];
    }

    /** @param array<string,mixed> $data */
    private function createVersion(PracticeQuestion $question, User $actor, array $data, int $versionNumber): PracticeQuestionVersion
    {
        $options = array_values($data['options']);
        $keys = collect($options)->map(fn (array $option): string => strtoupper(trim((string) $option['option_key'])))->values()->all();
        $correct = strtoupper(trim((string) $data['correct_option_key']));
        if (count($keys) !== count(array_unique($keys)) || ! in_array($correct, $keys, true)) {
            throw ValidationException::withMessages(['correct_option_key' => 'The correct answer must match one unique option key.']);
        }
        $version = $question->versions()->create(['version_number' => $versionNumber, 'prompt' => trim((string) $data['prompt']), 'explanation' => blank($data['explanation'] ?? null) ? null : trim((string) $data['explanation']), 'correct_option_key' => $correct, 'created_by_user_id' => $actor->id]);
        foreach ($options as $index => $option) {
            $version->options()->create(['option_key' => strtoupper(trim((string) $option['option_key'])), 'sequence' => $index + 1, 'content' => trim((string) $option['content'])]);
        }

        return $version->refresh();
    }

    private function assertReady(PracticeQuestion $question): void
    {
        $question->load('currentVersion.options');
        if ($question->rights_verified_at === null) {
            throw ValidationException::withMessages(['rights_verified' => 'Confirm the publication rights before review.']);
        }
        if ($question->currentVersion->options->count() < 2 || ! $question->currentVersion->options->pluck('option_key')->contains($question->currentVersion->correct_option_key)) {
            throw ValidationException::withMessages(['options' => 'An objective question needs valid answer options and a correct answer.']);
        }
    }

    private function assertOwnedAttempt(User $user, PracticeAttempt $attempt): void
    {
        $student = $this->studentContext($user)['student'];
        abort_unless($attempt->student_record_id === $student->id, 403);
    }

    /** @param array<string,mixed> $context */
    private function questionEvent(PracticeQuestion $question, User $actor, string $action, ?string $from, ?string $to, ?int $version, array $context = []): void
    {
        $question->events()->create(['actor_user_id' => $actor->id, 'action' => $action, 'from_status' => $from, 'to_status' => $to, 'version_number' => $version, 'context' => $context, 'created_at' => now()]);
    }

    /** @param array<string,mixed> $context */
    private function attemptEvent(PracticeAttempt $attempt, User $actor, string $action, array $context): void
    {
        $attempt->events()->create(['actor_user_id' => $actor->id, 'action' => $action, 'context' => $context, 'created_at' => now()]);
    }
}
