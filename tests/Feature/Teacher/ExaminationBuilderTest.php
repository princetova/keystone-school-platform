<?php

use App\Models\AcademicOffering;
use App\Models\AcademicSession;
use App\Models\ExaminationDraft;
use App\Models\ExaminationDraftRevision;
use App\Models\ExaminationImportJob;
use App\Models\ExaminationQuestion;
use App\Models\SchoolGrade;
use App\Models\Subject;
use App\Models\TeacherRecord;
use App\Models\TeachingAssignment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array{manager: User, user: User, teacher: TeacherRecord, session: AcademicSession, grade: SchoolGrade, subject: Subject, offering: AcademicOffering, assignment: TeachingAssignment} */
function b4TeacherContext(string $email = 'exam.teacher@example.test', bool $currentSession = true): array
{
    $manager = User::factory()->create([
        'email_verified_at' => now(),
        'can_manage_teaching_assignments' => true,
    ]);
    $user = User::factory()->create([
        'email' => $email,
        'email_verified_at' => now(),
    ]);
    $teacher = TeacherRecord::query()->create([
        'user_id' => $user->id,
        'first_name' => 'Adaeze',
        'last_name' => 'Okafor',
        'email' => $email,
        'verified_by_user_id' => $manager->id,
        'verified_at' => now(),
        'activated_at' => now(),
    ]);
    $session = AcademicSession::query()->create([
        'name' => $currentSession ? '2026/2027' : '2025/2026',
        'current_marker' => $currentSession ? 1 : null,
        'created_by_user_id' => $manager->id,
        'updated_by_user_id' => $manager->id,
    ]);
    $grade = SchoolGrade::query()->create([
        'name' => $currentSession ? 'Senior Secondary One' : 'Senior Secondary Two',
        'code' => $currentSession ? 'SS1' : 'SS2',
        'sort_order' => $currentSession ? 4 : 5,
        'created_by_user_id' => $manager->id,
    ]);
    $subject = Subject::query()->create([
        'name' => $currentSession ? 'Mathematics' : 'Physics',
        'code' => $currentSession ? 'MTH' : 'PHY',
        'created_by_user_id' => $manager->id,
    ]);
    $offering = AcademicOffering::query()->create([
        'academic_session_id' => $session->id,
        'school_grade_id' => $grade->id,
        'subject_id' => $subject->id,
        'created_by_user_id' => $manager->id,
    ]);
    $assignment = TeachingAssignment::query()->create([
        'teacher_record_id' => $teacher->id,
        'academic_offering_id' => $offering->id,
        'status' => TeachingAssignment::STATUS_ASSIGNED,
        'current_marker' => 1,
        'assigned_at' => now(),
        'created_by_user_id' => $manager->id,
    ]);

    return compact('manager', 'user', 'teacher', 'session', 'grade', 'subject', 'offering', 'assignment');
}

/** @param array<string, mixed> $overrides */
function b4Draft(array $context, array $overrides = []): ExaminationDraft
{
    return ExaminationDraft::query()->create(array_merge([
        'teacher_record_id' => $context['teacher']->id,
        'academic_offering_id' => $context['offering']->id,
        'examination_type' => 'Midterm examination',
        'title' => 'Mathematics Midterm Examination',
        'duration_minutes' => 90,
        'expected_objective_count' => 1,
        'expected_theory_count' => 1,
        'expected_total_marks' => 7,
        'state' => ExaminationDraft::STATE_DRAFT,
    ], $overrides));
}

/** @return array<string, mixed> */
function b4Objective(string $number = '1', float $marks = 1): array
{
    return [
        'parent_question_id' => null,
        'question_type' => 'objective',
        'number_label' => $number,
        'prompt' => 'What is two plus two?',
        'marks' => $marks,
        'correct_option_key' => 'B',
        'options' => [
            ['option_key' => 'A', 'content' => 'Three'],
            ['option_key' => 'B', 'content' => 'Four'],
        ],
    ];
}

/** @param list<string> $lines */
function b4Docx(array $lines, bool $externalRelationship = false): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'keystone-exam-');
    if ($path === false) {
        throw new RuntimeException('Unable to create a DOCX fixture.');
    }

    $zip = new ZipArchive;
    if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException('Unable to open a DOCX fixture.');
    }

    $paragraphs = collect($lines)
        ->map(fn (string $line): string => '<w:p><w:r><w:t>'.htmlspecialchars($line, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</w:t></w:r></w:p>')
        ->implode('');
    $zip->addFromString('[Content_Types].xml', '<?xml version="1.0"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="xml" ContentType="application/xml"/><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/></Types>');
    $zip->addFromString('_rels/.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/></Relationships>');
    $zip->addFromString('word/document.xml', '<?xml version="1.0" encoding="UTF-8"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body>'.$paragraphs.'</w:body></w:document>');
    if ($externalRelationship) {
        $zip->addFromString('word/_rels/document.xml.rels', '<?xml version="1.0"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="https://example.invalid/tracker.png" TargetMode="External"/></Relationships>');
    }
    $zip->close();

    return new UploadedFile(
        $path,
        'keystone-examination.docx',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        null,
        true,
    );
}

function b4MalformedDocx(): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'keystone-malformed-');
    if ($path === false) {
        throw new RuntimeException('Unable to create a malformed DOCX fixture.');
    }

    $zip = new ZipArchive;
    if ($zip->open($path, ZipArchive::OVERWRITE) !== true) {
        throw new RuntimeException('Unable to open a malformed DOCX fixture.');
    }
    $zip->addFromString('[Content_Types].xml', '<Types/>');
    $zip->addFromString('_rels/.rels', '<Relationships/>');
    $zip->addFromString('word/styles.xml', '<styles/>');
    $zip->close();

    return new UploadedFile(
        $path,
        'malformed.docx',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        null,
        true,
    );
}

it('limits examination authoring to an active teacher and exact assigned offering', function () {
    $context = b4TeacherContext();

    $this->get('/teacher/examinations')->assertRedirect('/login');
    $this->actingAs(User::factory()->create(['email_verified_at' => now()]))
        ->get('/teacher/examinations')
        ->assertForbidden();

    $this->actingAs($context['user'])->get('/teacher/examinations')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('teacher/examinations/Index')
            ->where('teacher.first_name', 'Adaeze')
            ->has('offerings', 1)
            ->where('offerings.0.subject', 'Mathematics'));

    $this->actingAs($context['user'])->post('/teacher/examinations', [
        'academic_offering_id' => $context['offering']->id,
        'examination_type' => 'Midterm examination',
        'title' => 'Mathematics Midterm Examination',
        'duration_minutes' => 90,
        'expected_objective_count' => 20,
        'expected_theory_count' => 5,
        'expected_total_marks' => 100,
    ])->assertSessionHasNoErrors();

    $draft = ExaminationDraft::query()->firstOrFail();
    expect($draft->teacher_record_id)->toBe($context['teacher']->id)
        ->and($draft->state)->toBe(ExaminationDraft::STATE_DRAFT)
        ->and(ExaminationDraftRevision::query()->count())->toBe(1);

    $otherContext = b4TeacherContext('other.exam.teacher@example.test', false);
    $this->actingAs($otherContext['user'])
        ->get("/teacher/examinations/{$draft->id}/edit")
        ->assertForbidden();
    $this->actingAs($context['user'])->post('/teacher/examinations', [
        'academic_offering_id' => $otherContext['offering']->id,
        'examination_type' => 'Midterm examination',
        'title' => 'Unauthorized paper',
        'duration_minutes' => 60,
        'expected_objective_count' => 1,
        'expected_theory_count' => 0,
        'expected_total_marks' => 1,
    ])->assertSessionHasErrors('academic_offering_id');
});

it('authors validates submits and then locks a structured examination draft', function () {
    $context = b4TeacherContext();
    $draft = b4Draft($context, ['expected_objective_count' => 2, 'expected_total_marks' => 10]);

    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/questions", b4Objective('1', 2))->assertSessionHasNoErrors();
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/questions", b4Objective('2', 2))->assertSessionHasNoErrors();
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/questions", [
        'parent_question_id' => null,
        'question_type' => 'theory',
        'number_label' => '1',
        'prompt' => 'Answer the following structured question.',
        'marks' => 0,
    ])->assertSessionHasNoErrors();

    $theory = ExaminationQuestion::query()->where('question_type', 'theory')->firstOrFail();
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/questions", [
        'parent_question_id' => $theory->id,
        'question_type' => 'theory',
        'number_label' => '1a',
        'prompt' => 'Show the complete working.',
        'marks' => 6,
    ])->assertSessionHasNoErrors();

    $roots = $draft->questions()->whereNull('parent_question_id')->orderBy('sequence')->pluck('id')->all();
    $this->actingAs($context['user'])->put("/teacher/examinations/{$draft->id}/question-order", [
        'question_ids' => array_reverse($roots),
    ])->assertSessionHasNoErrors();

    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/validate")
        ->assertSessionHasNoErrors();
    expect($draft->fresh()->state)->toBe(ExaminationDraft::STATE_READY);

    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/submit")
        ->assertSessionHasNoErrors();
    expect($draft->fresh()->state)->toBe(ExaminationDraft::STATE_SUBMITTED)
        ->and($draft->fresh()->submitted_at)->not->toBeNull();

    $this->actingAs($context['user'])->put("/teacher/examinations/{$draft->id}", [
        'examination_type' => 'Changed',
        'title' => 'Changed after submission',
        'duration_minutes' => 90,
        'expected_objective_count' => 2,
        'expected_theory_count' => 1,
        'expected_total_marks' => 10,
    ])->assertForbidden();

    expect(Schema::hasColumn('examination_drafts', 'published_at'))->toBeFalse()
        ->and(Schema::hasColumn('examination_drafts', 'scheduled_at'))->toBeFalse();
});

it('rejects incomplete papers and prevents edits after an assignment is revoked', function () {
    $context = b4TeacherContext();
    $draft = b4Draft($context);

    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/questions", [
        'question_type' => 'objective',
        'number_label' => '1',
        'prompt' => 'Incomplete objective',
        'marks' => 1,
        'correct_option_key' => 'A',
        'options' => [['option_key' => 'A', 'content' => 'Only option']],
    ])->assertSessionHasErrors('options');

    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/validate")
        ->assertSessionHasErrors('examination');

    $context['assignment']->forceFill([
        'status' => TeachingAssignment::STATUS_REVOKED,
        'current_marker' => null,
        'revoked_at' => now(),
    ])->save();

    $this->actingAs($context['user'])->put("/teacher/examinations/{$draft->id}", [
        'examination_type' => 'Midterm examination',
        'title' => 'Blocked update',
        'duration_minutes' => 90,
        'expected_objective_count' => 1,
        'expected_theory_count' => 1,
        'expected_total_marks' => 7,
    ])->assertForbidden();
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/submit")
        ->assertForbidden();
});

it('extracts a template docx privately and requires explicit teacher confirmation', function () {
    Storage::fake('local');
    $context = b4TeacherContext();
    $draft = b4Draft($context);
    $file = b4Docx([
        'KEYSTONE EXAMINATION TEMPLATE V1',
        '[OBJECTIVE]',
        '1. What is two plus two?',
        'A. Three',
        'B. Four',
        'ANSWER: B',
        'MARKS: 1',
        '[THEORY]',
        '1. Answer the structured question.',
        'MARKS: 0',
        '1(a) Show the complete working.',
        'MARKS: 6',
    ], true);

    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/imports", [
        'document' => $file,
    ])->assertSessionHasNoErrors();

    $job = ExaminationImportJob::query()->firstOrFail();
    expect($job->status)->toBe('review_required')
        ->and($job->warnings)->toContain('External document content was blocked and was not fetched. Review the affected content manually.')
        ->and($draft->questions()->count())->toBe(0);
    Storage::disk('local')->assertExists($job->stored_path);

    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/imports/{$job->id}/confirm", [
        'confirmed' => true,
    ])->assertSessionHasNoErrors();

    expect($draft->questions()->count())->toBe(3)
        ->and($job->fresh()->status)->toBe('confirmed')
        ->and($draft->fresh()->import_reviewed_at)->not->toBeNull();
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/imports/{$job->id}/confirm", [
        'confirmed' => true,
    ])->assertSessionHasErrors('import');
});

it('fails malformed duplicate and oversized Word imports without replacing draft questions', function () {
    Storage::fake('local');
    $context = b4TeacherContext();
    $draft = b4Draft($context);
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/questions", b4Objective())->assertSessionHasNoErrors();

    $malformed = b4MalformedDocx();
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/imports", [
        'document' => $malformed,
    ])->assertSessionHasNoErrors();
    expect(ExaminationImportJob::query()->latest()->firstOrFail()->status)->toBe('failed')
        ->and($draft->questions()->count())->toBe(1);

    $duplicate = b4Docx([
        'KEYSTONE EXAMINATION TEMPLATE V1',
        '[OBJECTIVE]',
        '1. First version?',
        'A. Yes',
        'B. No',
        'ANSWER: A',
        'MARKS: 1',
        '1. Duplicate version?',
        'A. Yes',
        'B. No',
        'ANSWER: B',
        'MARKS: 1',
    ]);
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/imports", [
        'document' => $duplicate,
    ])->assertSessionHasNoErrors();
    expect(ExaminationImportJob::query()->latest()->firstOrFail()->status)->toBe('failed')
        ->and($draft->questions()->count())->toBe(1);

    $oversized = UploadedFile::fake()->create(
        'oversized.docx',
        6000,
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
    );
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/imports", [
        'document' => $oversized,
    ])->assertSessionHasErrors('document');
});

it('keeps revision snapshots immutable', function () {
    $context = b4TeacherContext();
    $draft = b4Draft($context);
    $this->actingAs($context['user'])->post("/teacher/examinations/{$draft->id}/questions", b4Objective())->assertSessionHasNoErrors();

    $revision = ExaminationDraftRevision::query()->firstOrFail();
    expect(fn () => $revision->update(['reason' => 'Rewritten history']))
        ->toThrow(LogicException::class, 'Examination revisions are immutable.')
        ->and(fn () => $revision->delete())
        ->toThrow(LogicException::class, 'Examination revisions are immutable.');
});
