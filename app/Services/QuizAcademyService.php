<?php

namespace App\Services;

use App\Models\PracticeAttempt;
use App\Models\PracticeAttemptQuestion;
use App\Models\PracticeQuestion;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class QuizAcademyService
{
    public function __construct(
        private readonly PracticeCentreService $practice,
        private readonly StudentAcademicWorkspaceService $academics,
    ) {}

    /** @return array<string,mixed> */
    public function dashboard(User $user): array
    {
        $context = $this->practice->studentContext($user);
        $enrollment = $context['enrollment'];
        if ($enrollment === null || $context['subject_ids'] === []) {
            return ['grade' => null, 'subjects' => [], 'topics' => [], 'modes' => $this->modes(), 'progress' => $this->progress($context['student']), 'history' => $this->history($user)];
        }

        $base = PracticeQuestion::query()->published()->where('school_grade_id', $enrollment->school_grade_id)->whereIn('subject_id', $context['subject_ids']);
        $subjects = $this->academics->offerings($enrollment)->map(function ($offering) use ($base): array {
            return ['id' => $offering->subject->id, 'name' => $offering->subject->name, 'code' => $offering->subject->code, 'question_count' => (clone $base)->where('subject_id', $offering->subject_id)->count()];
        })->values()->all();
        $topicRows = (clone $base)->with('subject:id,name')->select(['subject_id', 'topic'])->distinct()->orderBy('topic')->get();

        return [
            'grade' => ['id' => $enrollment->school_grade_id, 'name' => $enrollment->schoolGrade->name],
            'subjects' => $subjects,
            'topics' => $topicRows->map(fn (PracticeQuestion $question): array => ['subject_id' => $question->subject_id, 'subject' => $question->subject->name, 'topic' => $question->topic])->values()->all(),
            'modes' => $this->modes(),
            'progress' => $this->progress($context['student']),
            'history' => $this->history($user),
        ];
    }

    /** @param array<string,mixed> $data */
    public function start(User $user, array $data): PracticeAttempt
    {
        $context = $this->practice->studentContext($user);
        $enrollment = $context['enrollment'];
        $mode = (string) $data['mode'];
        $subjectId = (int) $data['subject_id'];
        if ($enrollment === null || ! in_array($subjectId, $context['subject_ids'], true)) {
            throw ValidationException::withMessages(['subject_id' => 'This subject is not part of your current verified enrollment.']);
        }
        if ($mode === PracticeAttempt::MODE_QUIZ_TOPIC && blank($data['topic'] ?? null)) {
            throw ValidationException::withMessages(['topic' => 'Choose a topic for a Topic Challenge.']);
        }
        $duration = $mode === PracticeAttempt::MODE_QUIZ_TIMED ? (int) ($data['duration_seconds'] ?? 300) : null;
        if ($mode === PracticeAttempt::MODE_QUIZ_TIMED && ! in_array($duration, [300, 600, 900], true)) {
            throw ValidationException::withMessages(['duration_seconds' => 'Choose an approved timed challenge length.']);
        }

        $query = PracticeQuestion::query()->published()->with('currentVersion.options')->where('school_grade_id', $enrollment->school_grade_id)->where('subject_id', $subjectId);
        if (filled($data['topic'] ?? null)) {
            $query->where('topic', trim((string) $data['topic']));
        }
        $count = (int) $data['question_count'];
        $questions = $query->inRandomOrder()->limit($count)->get();
        if ($questions->count() < $count) {
            throw ValidationException::withMessages(['question_count' => "Only {$questions->count()} approved question(s) match this quiz selection."]);
        }

        return DB::transaction(function () use ($user, $context, $enrollment, $mode, $subjectId, $data, $duration, $questions): PracticeAttempt {
            $startedAt = now();
            $attempt = PracticeAttempt::query()->create([
                'student_record_id' => $context['student']->id, 'school_grade_id' => $enrollment->school_grade_id, 'subject_id' => $subjectId,
                'mode' => $mode, 'topic' => blank($data['topic'] ?? null) ? null : trim((string) $data['topic']), 'status' => PracticeAttempt::STATUS_IN_PROGRESS,
                'question_count' => $questions->count(), 'duration_seconds' => $duration, 'started_at' => $startedAt,
                'deadline_at' => $duration === null ? null : $startedAt->copy()->addSeconds($duration),
            ]);
            foreach ($questions->values() as $index => $question) {
                $version = $question->currentVersion;
                $keys = $version->options->pluck('option_key')->map(fn ($key): string => (string) $key)->all();
                shuffle($keys);
                $attempt->questions()->create(['practice_question_id' => $question->id, 'practice_question_version_id' => $version->id, 'sequence' => $index + 1, 'option_order' => $keys]);
            }
            $attempt->events()->create(['actor_user_id' => $user->id, 'action' => 'quiz_started', 'context' => ['mode' => $mode, 'duration_seconds' => $duration, 'question_count' => $questions->count()], 'created_at' => now()]);

            return $attempt;
        });
    }

    public function answer(User $user, PracticeAttempt $attempt, PracticeAttemptQuestion $item, string $optionKey): PracticeAttempt
    {
        $this->assertQuizAttempt($user, $attempt);

        return $this->practice->answer($user, $attempt, $item, $optionKey);
    }

    public function markForReview(User $user, PracticeAttempt $attempt, PracticeAttemptQuestion $item, bool $marked): PracticeAttemptQuestion
    {
        $this->assertQuizAttempt($user, $attempt);

        return $this->practice->markForReview($user, $attempt, $item, $marked);
    }

    public function submit(User $user, PracticeAttempt $attempt): PracticeAttempt
    {
        $this->assertQuizAttempt($user, $attempt);

        return $this->practice->submit($user, $attempt);
    }

    /** @return array<string,mixed> */
    public function payload(PracticeAttempt $attempt): array
    {
        return $this->practice->attemptPayload($attempt);
    }

    /** @return array<string,mixed> */
    public function history(User $user): array
    {
        $student = $this->practice->studentContext($user)['student'];
        $attempts = PracticeAttempt::query()->with(['subject:id,name', 'schoolGrade:id,name'])->where('student_record_id', $student->id)->whereIn('mode', $this->quizModes())->whereIn('status', [PracticeAttempt::STATUS_SUBMITTED, PracticeAttempt::STATUS_EXPIRED])->latest('submitted_at')->paginate(8)->withQueryString();
        $payload = $attempts->toArray();
        $payload['data'] = $attempts->getCollection()->map(fn (PracticeAttempt $attempt): array => [
            'id' => $attempt->id, 'mode' => $attempt->mode, 'status' => $attempt->status, 'mode_label' => $this->modeLabel($attempt->mode),
            'subject' => $attempt->subject->name, 'topic' => $attempt->topic, 'score_percent' => (float) $attempt->score_percent,
            'correct_count' => $attempt->correct_count, 'question_count' => $attempt->question_count, 'submitted_at' => $attempt->submitted_at?->toIso8601String(),
        ])->values()->all();

        return $payload;
    }

    /** @return array<string,mixed> */
    private function progress(StudentRecord $student): array
    {
        $query = PracticeAttempt::query()->where('student_record_id', $student->id)->whereIn('mode', $this->quizModes())->whereIn('status', [PracticeAttempt::STATUS_SUBMITTED, PracticeAttempt::STATUS_EXPIRED]);
        $scores = (clone $query)->whereNotNull('score_percent')->latest('submitted_at')->limit(8)->pluck('score_percent')->map(fn ($score): float => (float) $score)->reverse()->values()->all();

        return ['completed_quizzes' => (clone $query)->count(), 'subjects_practised' => (clone $query)->distinct('subject_id')->count('subject_id'), 'topics_practised' => (clone $query)->whereNotNull('topic')->distinct('topic')->count('topic'), 'average_score' => round((float) ((clone $query)->avg('score_percent') ?? 0), 2), 'trend' => $scores];
    }

    /** @return list<array<string,mixed>> */
    private function modes(): array
    {
        return [
            ['key' => PracticeAttempt::MODE_QUIZ_QUICK, 'label' => 'Quick Practice', 'description' => 'A short, focused run across one subject.', 'duration_seconds' => null],
            ['key' => PracticeAttempt::MODE_QUIZ_TOPIC, 'label' => 'Topic Challenge', 'description' => 'Stay with one topic until the pattern becomes clear.', 'duration_seconds' => null],
            ['key' => PracticeAttempt::MODE_QUIZ_TIMED, 'label' => 'Timed Challenge', 'description' => 'A server-timed sprint with a clear finish line.', 'duration_seconds' => 300],
            ['key' => 'mixed_revision', 'label' => 'Mixed Revision', 'description' => 'Coming later as the question bank grows.', 'duration_seconds' => null, 'coming_soon' => true],
            ['key' => 'personal_challenge', 'label' => 'Personal Challenge', 'description' => 'Coming later with a verified challenge history.', 'duration_seconds' => null, 'coming_soon' => true],
            ['key' => 'teacher_assigned', 'label' => 'Teacher-Assigned Quiz', 'description' => 'Coming later with an approved assignment workflow.', 'duration_seconds' => null, 'coming_soon' => true],
        ];
    }

    /** @return list<string> */
    private function quizModes(): array
    {
        return [PracticeAttempt::MODE_QUIZ_QUICK, PracticeAttempt::MODE_QUIZ_TOPIC, PracticeAttempt::MODE_QUIZ_TIMED];
    }

    private function modeLabel(string $mode): string
    {
        $record = collect($this->modes())->firstWhere('key', $mode);

        return is_array($record) ? (string) $record['label'] : 'Quiz';
    }

    private function assertQuizAttempt(User $user, PracticeAttempt $attempt): void
    {
        $this->practice->studentContext($user);
        abort_unless(in_array($attempt->mode, $this->quizModes(), true), 404);
    }
}
