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

/** @return array{author:User,publisher:User,studentUser:User,otherUser:User,grade:SchoolGrade,otherGrade:SchoolGrade,subject:Subject,otherSubject:Subject,offering:AcademicOffering,student:StudentRecord,other:StudentRecord} */
function d4Context(): array
{
    $author = User::factory()->create(['email_verified_at' => now(), 'can_manage_practice_questions' => true]);
    $publisher = User::factory()->create(['email_verified_at' => now(), 'can_publish_practice_questions' => true]);
    $studentUser = User::factory()->create(['email' => 'practice.student@example.test', 'email_verified_at' => now()]);
    $otherUser = User::factory()->create(['email' => 'practice.other@example.test', 'email_verified_at' => now()]);
    $session = AcademicSession::query()->create(['name' => '2026/2027', 'current_marker' => 1, 'created_by_user_id' => $author->id, 'updated_by_user_id' => $author->id]);
    $grade = SchoolGrade::query()->create(['name' => 'Junior Secondary One', 'code' => 'JS1', 'sort_order' => 1, 'created_by_user_id' => $author->id]);
    $otherGrade = SchoolGrade::query()->create(['name' => 'Junior Secondary Two', 'code' => 'JS2', 'sort_order' => 2, 'created_by_user_id' => $author->id]);
    $subject = Subject::query()->create(['name' => 'Mathematics', 'code' => 'MTH', 'created_by_user_id' => $author->id]);
    $otherSubject = Subject::query()->create(['name' => 'Physics', 'code' => 'PHY', 'created_by_user_id' => $author->id]);
    $offering = AcademicOffering::query()->create(['academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'subject_id' => $subject->id, 'created_by_user_id' => $author->id]);
    $student = d4Student($studentUser, $grade, $session, 101, 'Amina');
    $other = d4Student($otherUser, $otherGrade, $session, 102, 'Bola');

    return compact('author', 'publisher', 'studentUser', 'otherUser', 'grade', 'otherGrade', 'subject', 'otherSubject', 'offering', 'student', 'other');
}

function d4Student(User $user, SchoolGrade $grade, AcademicSession $session, int $sequence, string $firstName): StudentRecord
{
    $registration = 'KS/KJ/26/'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    $record = StudentRecord::query()->create(['student_reference' => $registration, 'first_name' => $firstName, 'last_name' => 'Practice', 'registration_number' => $registration, 'admission_section' => 'junior', 'admission_year' => 2026, 'registration_sequence' => $sequence, 'name' => $firstName.' Practice', 'email' => $user->email, 'verified_at' => now(), 'user_id' => $user->id, 'activated_at' => now()]);
    StudentEnrollment::query()->create(['student_record_id' => $record->id, 'academic_session_id' => $session->id, 'school_grade_id' => $grade->id, 'status' => StudentEnrollment::STATUS_ENROLLED, 'current_marker' => 1, 'created_by_user_id' => $user->id]);

    return $record;
}

/** @param array<string,mixed> $overrides */
function d4Question(array $context, array $overrides = []): PracticeQuestion
{
    $question = PracticeQuestion::query()->create(array_merge(['school_grade_id' => $context['grade']->id, 'subject_id' => $context['subject']->id, 'topic' => 'Fractions', 'difficulty' => 'easy', 'question_type' => 'objective', 'collection_name' => 'Number Sense Foundations', 'source_type' => PracticeQuestion::SOURCE_KEYSTONE, 'source_label' => 'KEYSTONE PRACTICE QUESTIONS', 'rights_verified_at' => now(), 'rights_verified_by_user_id' => $context['author']->id, 'status' => PracticeQuestion::STATUS_PUBLISHED, 'created_by_user_id' => $context['author']->id, 'updated_by_user_id' => $context['author']->id, 'published_by_user_id' => $context['publisher']->id, 'published_at' => now()], $overrides));
    $version = $question->versions()->create(['version_number' => 1, 'prompt' => 'What is one half of 10?', 'explanation' => 'Divide 10 into two equal parts: 5.', 'correct_option_key' => 'B', 'created_by_user_id' => $context['author']->id]);
    $version->options()->createMany([['option_key' => 'A', 'sequence' => 1, 'content' => '2'], ['option_key' => 'B', 'sequence' => 2, 'content' => '5'], ['option_key' => 'C', 'sequence' => 3, 'content' => '10']]);

    return $question->fresh(['currentVersion.options']);
}

it('keeps official examination questions separate and enforces staff authoring and publication permissions', function () {
    $context = d4Context();
    $payload = ['school_grade_id' => $context['grade']->id, 'subject_id' => $context['subject']->id, 'topic' => 'Algebra', 'difficulty' => 'medium', 'question_type' => 'objective', 'collection_name' => 'Algebra Foundations', 'source_type' => 'keystone_original', 'source_label' => 'ignored', 'rights_verified' => true, 'prompt' => 'Solve x + 2 = 5.', 'explanation' => 'Subtract two from both sides.', 'correct_option_key' => 'B', 'options' => [['option_key' => 'A', 'content' => '2'], ['option_key' => 'B', 'content' => '3']]];
    $this->actingAs($context['author'])->post('/staff/practice-questions', $payload)->assertRedirect();
    $question = PracticeQuestion::query()->firstOrFail();
    expect($question->status)->toBe(PracticeQuestion::STATUS_DRAFT)->and($question->versions()->count())->toBe(1);
    $this->actingAs($context['author'])->post("/staff/practice-questions/{$question->id}/submit-review")->assertSessionHasNoErrors();
    $this->actingAs($context['author'])->post("/staff/practice-questions/{$question->id}/publish")->assertForbidden();
    $this->actingAs($context['publisher'])->post("/staff/practice-questions/{$question->id}/publish")->assertSessionHasNoErrors();
    expect($question->fresh()->status)->toBe(PracticeQuestion::STATUS_PUBLISHED)->and($question->events()->count())->toBe(3);
    $this->actingAs($context['studentUser'])->get('/staff/practice-questions')->assertForbidden();
});

it('preserves question versions and only exposes published questions in the students verified grade and subjects', function () {
    $context = d4Context();
    $published = d4Question($context);
    d4Question($context, ['status' => PracticeQuestion::STATUS_DRAFT]);
    $other = d4Question($context, ['school_grade_id' => $context['otherGrade']->id, 'subject_id' => $context['otherSubject']->id, 'topic' => 'Motion']);
    $this->actingAs($context['studentUser'])->get('/student/practice-centre')->assertInertia(fn (Assert $page) => $page->component('student/PracticeCentre')->has('questions.data', 1)->where('questions.data.0.id', $published->id)->where('options.grade.name', 'Junior Secondary One'));
    $this->actingAs($context['studentUser'])->get('/student/practice-centre?subject_id='.$context['otherSubject']->id)->assertInertia(fn (Assert $page) => $page->has('questions.data', 0));
    $this->actingAs($context['studentUser'])->get('/student/practice-centre?search=Motion')->assertInertia(fn (Assert $page) => $page->has('questions.data', 0));
    $this->actingAs($context['author'])->put("/staff/practice-questions/{$published->id}", ['school_grade_id' => $context['grade']->id, 'subject_id' => $context['subject']->id, 'topic' => 'Fractions', 'difficulty' => 'hard', 'question_type' => 'objective', 'collection_name' => 'Number Sense Foundations', 'source_type' => 'keystone_original', 'source_label' => 'ignored', 'rights_verified' => true, 'prompt' => 'A revised question.', 'explanation' => 'Revised explanation.', 'correct_option_key' => 'A', 'options' => [['option_key' => 'A', 'content' => 'Correct'], ['option_key' => 'B', 'content' => 'Incorrect']]])->assertSessionHasErrors('question');
    expect($published->versions()->count())->toBe(1)->and($other->fresh()->status)->toBe(PracticeQuestion::STATUS_PUBLISHED);
});

it('creates an untimed practice session, scores on the server, randomizes option order and keeps attempts private', function () {
    $context = d4Context();
    d4Question($context);
    $this->actingAs($context['studentUser'])->post('/student/practice-centre/sessions', ['subject_id' => $context['subject']->id, 'question_count' => 1])->assertRedirect();
    $attempt = PracticeAttempt::query()->firstOrFail();
    $item = $attempt->questions()->firstOrFail()->load('version.options');
    expect($item->option_order)->toHaveCount(3)->and($item->option_order)->toContain('A')->toContain('B')->toContain('C');
    $this->actingAs($context['studentUser'])->get("/student/practice-centre/sessions/{$attempt->id}")->assertInertia(fn (Assert $page) => $page->component('student/PracticeSession')->where('session.status', PracticeAttempt::STATUS_IN_PROGRESS)->missing('session.questions.0.correct_option_key'));
    $this->actingAs($context['studentUser'])->post("/student/practice-centre/sessions/{$attempt->id}/questions/{$item->id}/answer", ['option_key' => 'B'])->assertSessionHasNoErrors();
    $this->actingAs($context['studentUser'])->post("/student/practice-centre/sessions/{$attempt->id}/submit")->assertRedirect();
    $submitted = $attempt->fresh();
    expect($submitted->status)->toBe(PracticeAttempt::STATUS_SUBMITTED)->and($submitted->correct_count)->toBe(1)->and((float) $submitted->score_percent)->toBe(100.0);
    $this->actingAs($context['studentUser'])->get("/student/practice-centre/sessions/{$attempt->id}")->assertInertia(fn (Assert $page) => $page->where('session.questions.0.correct_option_key', 'B')->where('session.questions.0.explanation', 'Divide 10 into two equal parts: 5.'));
    $this->actingAs($context['otherUser'])->get("/student/practice-centre/sessions/{$attempt->id}")->assertForbidden();
    $this->actingAs($context['studentUser'])->post("/student/practice-centre/sessions/{$attempt->id}/submit")->assertRedirect();
    expect($attempt->fresh()->events()->where('action', 'submitted')->count())->toBe(1);
});
