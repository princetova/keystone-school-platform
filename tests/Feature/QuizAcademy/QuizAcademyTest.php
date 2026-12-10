<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\PracticeAttempt;
use App\Models\PracticeQuestion;
use App\Models\SchoolGrade;
use App\Models\StudentEnrollment;
use App\Models\StudentRecord;
use App\Models\Subject;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array{studentUser:User,otherUser:User,author:User,publisher:User,grade:SchoolGrade,subject:Subject,offering:AcademicOffering,student:StudentRecord} */
function d5Context(): array
{
    $author = User::factory()->create(['email_verified_at' => now()]);
    $publisher = User::factory()->create(['email_verified_at' => now()]);
    $studentUser = User::factory()->create(['email' => 'quiz.student@example.test', 'email_verified_at' => now()]);
    $otherUser = User::factory()->create(['email' => 'quiz.other@example.test', 'email_verified_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $author->id, 'updated_by_user_id' => $author->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Junior Secondary One', 'code' => 'JS1', 'sort_order' => 1, 'created_by_user_id' => $author->id]);
    $subject = Subject::query()->create(['name' => 'Mathematics', 'code' => 'MTH', 'created_by_user_id' => $author->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $author->id]);
    $student = d5Student($studentUser, $grade, $session, 201, 'Chioma');

    return compact('studentUser', 'otherUser', 'author', 'publisher', 'grade', 'subject', 'offering', 'student');
}

function d5Student(User $user, SchoolGrade $grade, AcademicSession $session, int $sequence, string $firstName): StudentRecord
{
    $registration = 'KS/KJ/26/'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    $record = StudentRecord::query()->create(['student_reference' => $registration, 'first_name' => $firstName, 'last_name' => 'Quiz', 'registration_number' => $registration, 'admission_section' => 'junior', 'admission_year' => 2026, 'registration_sequence' => $sequence, 'name' => $firstName.' Quiz', 'email' => $user->email, 'verified_at' => now(), 'user_id' => $user->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $record->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'created_by_user_id' => $user->id]);

    return $record;
}

function d5Question(array $context, int $number, string $topic = 'Fractions'): PracticeQuestion
{
    $question = PracticeQuestion::query()->create(['school_grade_id' => $context['grade']->id, 'subject_id' => $context['subject']->id, 'topic' => $topic, 'difficulty' => 'easy', 'question_type' => 'objective', 'collection_name' => 'Quiz Foundations', 'source_type' => PracticeQuestion::SOURCE_KEYSTONE, 'source_label' => 'KEYSTONE PRACTICE QUESTIONS', 'rights_verified_at' => now(), 'rights_verified_by_user_id' => $context['author']->id, 'status' => PracticeQuestion::STATUS_PUBLISHED, 'created_by_user_id' => $context['author']->id, 'updated_by_user_id' => $context['author']->id, 'published_by_user_id' => $context['publisher']->id, 'published_at' => now()]);
    $version = $question->versions()->create(['version_number' => 1, 'prompt' => "Which answer completes quiz question {$number}?", 'explanation' => "The verified answer for question {$number} is option B.", 'correct_option_key' => 'B', 'created_by_user_id' => $context['author']->id]);
    $version->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => 'Not this one'], ['option_key' => 'B', 'sequence' => 2, 'content' => 'The verified answer'], ['option_key' => 'C', 'sequence' => 3, 'content' => 'Another choice']]);

    return $question->fresh(['currentVersion.options']);
}

it('shows only authorized quiz modes and real enrolled question subjects', function () {
    $context = d5Context();
    d5Question($context, 1);
    d5Question($context, 2, 'Algebra');

    $this->actingAs($context['studentUser'])->get('/student/quiz-academy')->assertInertia(fn (Assert $page) => $page->component('student/QuizAcademy')->where('grade.name', 'Junior Secondary One')->has('subjects', 1)->has('topics', 2)->where('modes.0.key', PracticeAttempt::MODE_QUIZ_QUICK)->where('modes.1.key', PracticeAttempt::MODE_QUIZ_TOPIC)->where('modes.2.key', PracticeAttempt::MODE_QUIZ_TIMED));
});

it('runs a topic quiz, saves review marks, scores on the server and keeps history private', function () {
    $context = d5Context();
    d5Question($context, 1, 'Fractions');
    d5Question($context, 2, 'Fractions');
    d5Question($context, 3, 'Fractions');

    $this->actingAs($context['studentUser'])->post('/student/quiz-academy/sessions', ['mode' => PracticeAttempt::MODE_QUIZ_TOPIC, 'subject_id' => $context['subject']->id, 'topic' => 'Fractions', 'question_count' => 3])->assertRedirect();
    $attempt = PracticeAttempt::query()->firstOrFail();
    expect($attempt->mode)->toBe(PracticeAttempt::MODE_QUIZ_TOPIC)->and($attempt->deadline_at)->toBeNull();
    $item = $attempt->questions()->firstOrFail();
    $this->actingAs($context['studentUser'])->post("/student/quiz-academy/sessions/{$attempt->id}/questions/{$item->id}/review", ['marked' => true])->assertSessionHasNoErrors();
    expect($item->fresh()->marked_for_review)->toBeTrue();
    $this->actingAs($context['studentUser'])->get("/student/quiz-academy/sessions/{$attempt->id}")->assertInertia(fn (Assert $page) => $page->missing('session.questions.0.correct_option_key')->where('session.questions.0.marked_for_review', true));
    $this->actingAs($context['studentUser'])->post("/student/quiz-academy/sessions/{$attempt->id}/questions/{$item->id}/answer", ['option_key' => 'B'])->assertSessionHasNoErrors();
    $this->actingAs($context['studentUser'])->post("/student/quiz-academy/sessions/{$attempt->id}/submit")->assertRedirect();
    expect($attempt->fresh()->status)->toBe(PracticeAttempt::STATUS_SUBMITTED)->and((float) $attempt->fresh()->score_percent)->toBe(33.33);
    $this->actingAs($context['studentUser'])->get("/student/quiz-academy/sessions/{$attempt->id}")->assertInertia(fn (Assert $page) => $page->where('session.questions.0.correct_option_key', 'B'));
    $this->actingAs($context['otherUser'])->get("/student/quiz-academy/sessions/{$attempt->id}")->assertForbidden();
});

it('establishes a server deadline, finalizes expired quizzes and prevents duplicate finalization', function () {
    $context = d5Context();
    d5Question($context, 1);
    d5Question($context, 2);
    d5Question($context, 3);

    $this->actingAs($context['studentUser'])->post('/student/quiz-academy/sessions', ['mode' => PracticeAttempt::MODE_QUIZ_TIMED, 'subject_id' => $context['subject']->id, 'question_count' => 3, 'duration_seconds' => 300])->assertRedirect();
    $attempt = PracticeAttempt::query()->firstOrFail();
    expect($attempt->deadline_at)->not->toBeNull()->and($attempt->duration_seconds)->toBe(300);
    $attempt->update(['deadline_at' => now()->subSecond()]);
    $this->actingAs($context['studentUser'])->post("/student/quiz-academy/sessions/{$attempt->id}/submit")->assertRedirect();
    expect($attempt->fresh()->status)->toBe(PracticeAttempt::STATUS_EXPIRED)->and($attempt->fresh()->expired_at)->not->toBeNull();
    $this->actingAs($context['studentUser'])->post("/student/quiz-academy/sessions/{$attempt->id}/submit")->assertRedirect();
    expect($attempt->fresh()->events()->where('action', 'expired')->count())->toBe(1);
});
