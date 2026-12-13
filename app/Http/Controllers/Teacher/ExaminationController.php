<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\ExaminationApprovedVersion;
use App\Models\ExaminationDraft;
use App\Models\ExaminationDraftRevision;
use App\Models\ExaminationImportAsset;
use App\Models\ExaminationImportJob;
use App\Models\ExaminationQuestion;
use App\Models\ExaminationQuestionOption;
use App\Models\ExaminationReviewEvent;
use App\Services\ExaminationDraftService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final class ExaminationController extends Controller
{
    public function index(Request $request, ExaminationDraftService $service): Response
    {
        $teacher = $service->activeTeacher($request->user());
        $offerings = $service->assignedOfferings($request->user());
        $offeringIds = $offerings->pluck('id');
        $drafts = ExaminationDraft::query()->with(['academicOffering.academicSession:id,name', 'academicOffering.schoolGrade:id,name', 'academicOffering.subject:id,name'])
            ->where('teacher_record_id', $teacher->id)->whereIn('academic_offering_id', $offeringIds)->latest()->get();

        return Inertia::render('teacher/examinations/Index', [
            'teacher' => ['first_name' => $teacher->first_name, 'full_name' => trim($teacher->first_name.' '.$teacher->last_name)],
            'offerings' => $offerings->map(fn ($offering) => ['id' => $offering->id, 'session' => $offering->academicSession->name, 'grade' => $offering->schoolGrade->name, 'subject' => $offering->subject->name, 'subject_code' => $offering->subject->code]),
            'drafts' => $drafts->map(fn (ExaminationDraft $draft) => ['id' => $draft->id, 'title' => $draft->title, 'type' => $draft->examination_type, 'response_mode' => $draft->response_mode ?? ExaminationDraft::RESPONSE_MODE_DIGITAL, 'duration_minutes' => $draft->duration_minutes, 'state' => $draft->state, 'revision_number' => $draft->revision_number, 'session' => $draft->academicOffering->academicSession->name, 'grade' => $draft->academicOffering->schoolGrade->name, 'subject' => $draft->academicOffering->subject->name, 'updated_at' => $draft->updated_at?->toIso8601String()]),
        ]);
    }

    public function store(Request $request, ExaminationDraftService $service): RedirectResponse
    {
        $data = $this->createMetadata($request);
        $draft = $service->create($request->user(), $data);

        return to_route('teacher.examinations.edit', $draft)->with('status', 'Examination draft created.');
    }

    public function edit(Request $request, ExaminationDraft $examination): Response
    {
        Gate::authorize('view', $examination);
        $examination->load(['academicOffering.academicSession:id,name', 'academicOffering.schoolGrade:id,name', 'academicOffering.subject:id,name', 'questions.options', 'importJobs.assets', 'revisions:id,examination_draft_id,revision_number,reason,created_at']);
        $validation = app(ExaminationDraftService::class)->validationErrors($examination);

        return Inertia::render('teacher/examinations/Editor', [
            'status' => $request->session()->get('status'),
            'can_edit' => $request->user()->can('update', $examination),
            'draft' => ['id' => $examination->id, 'title' => $examination->title, 'examination_type' => $examination->examination_type, 'response_mode' => $examination->response_mode ?? ExaminationDraft::RESPONSE_MODE_DIGITAL, 'duration_minutes' => $examination->duration_minutes, 'expected_objective_count' => $examination->expected_objective_count, 'expected_theory_count' => $examination->expected_theory_count, 'expected_total_marks' => $examination->expected_total_marks, 'state' => $examination->state, 'revision_number' => $examination->revision_number, 'submitted_at' => $examination->submitted_at?->toIso8601String(), 'offering' => ['session' => $examination->academicOffering->academicSession->name, 'grade' => $examination->academicOffering->schoolGrade->name, 'subject' => $examination->academicOffering->subject->name]],
            'questions' => $examination->questions->map(fn (ExaminationQuestion $question) => ['id' => $question->id, 'parent_question_id' => $question->parent_question_id, 'question_type' => $question->question_type, 'sequence' => $question->sequence, 'number_label' => $question->number_label, 'prompt' => $question->prompt, 'marks' => $question->marks, 'correct_option_key' => $question->correct_option_key, 'source' => $question->source, 'import_warning' => $question->import_warning, 'options' => $question->options->map(fn (ExaminationQuestionOption $option) => ['id' => $option->id, 'option_key' => $option->option_key, 'content' => $option->content])->values()])->values(),
            'imports' => $examination->importJobs->map(fn (ExaminationImportJob $job) => ['id' => $job->id, 'filename' => $job->original_filename, 'status' => $job->status, 'warnings' => $job->warnings ?? [], 'errors' => $job->errors ?? [], 'parsed_questions' => is_array($job->parsed_payload) && is_array($job->parsed_payload['questions'] ?? null) ? $job->parsed_payload['questions'] : [], 'assets' => $job->assets->map(fn (ExaminationImportAsset $asset) => ['name' => $asset->original_name, 'type' => $asset->media_type, 'warning' => $asset->warning ?? 'Review this embedded asset manually.']), 'confirmed_at' => $job->confirmed_at?->toIso8601String()])->values(),
            'validation_errors' => $validation,
            'revisions' => $examination->revisions->take(20)->map(fn (ExaminationDraftRevision $revision) => ['number' => $revision->revision_number, 'reason' => $revision->reason, 'created_at' => $revision->created_at->toIso8601String()])->values(),
            'review_events' => ExaminationReviewEvent::query()->where('examination_draft_id', $examination->id)->latest('created_at')->get()->map(fn (ExaminationReviewEvent $event) => ['action' => $event->action, 'reason' => $event->reason, 'to_state' => $event->to_state, 'created_at' => $event->created_at->toIso8601String()])->values(),
        ]);
    }

    public function paperTheory(Request $request, ExaminationDraft $examination): Response
    {
        Gate::authorize('view', $examination);
        $version = ExaminationApprovedVersion::query()->where('examination_draft_id', $examination->id)->latest('version_number')->firstOrFail();
        $metadata = $version->snapshot['metadata'] ?? [];
        abort_unless(($metadata['response_mode'] ?? ExaminationDraft::RESPONSE_MODE_DIGITAL) === ExaminationDraft::RESPONSE_MODE_HYBRID, 422, 'Only hybrid examinations have a paper-theory master.');
        abort_unless(in_array($examination->state, [ExaminationDraft::STATE_APPROVED, ExaminationDraft::STATE_SCHEDULED, ExaminationDraft::STATE_AVAILABLE, ExaminationDraft::STATE_CLOSED], true), 422, 'The examination must be approved before its paper-theory master can be printed.');

        return Inertia::render('teacher/examinations/PaperTheory', [
            'paper' => [
                'title' => $metadata['title'] ?? $examination->title,
                'session' => $examination->academicOffering->academicSession->name,
                'grade' => $examination->academicOffering->schoolGrade->name,
                'subject' => $examination->academicOffering->subject->name,
                'version' => $version->version_number,
                'instructions' => 'Answer every theory question on the supplied examination paper. Use your registration number and follow the invigilator instructions.',
                'questions' => collect(is_array($version->snapshot['questions'] ?? null) ? $version->snapshot['questions'] : [])->filter(fn ($question): bool => is_array($question) && ($question['question_type'] ?? null) === 'theory')->map(fn (array $question): array => ['number_label' => (string) ($question['number_label'] ?? ''), 'prompt' => (string) ($question['prompt'] ?? ''), 'marks' => (string) ($question['marks'] ?? '0.00')])->values()->all(),
            ],
        ]);
    }

    public function update(Request $request, ExaminationDraft $examination, ExaminationDraftService $service): RedirectResponse
    {
        Gate::authorize('update', $examination);
        $service->updateMetadata($request->user(), $examination, $this->metadata($request));

        return back()->with('status', 'Draft metadata saved.');
    }

    public function storeQuestion(Request $request, ExaminationDraft $examination, ExaminationDraftService $service): RedirectResponse
    {
        Gate::authorize('update', $examination);
        $service->addQuestion($request->user(), $examination, $this->question($request));

        return back()->with('status', 'Question added to the draft.');
    }

    public function updateQuestion(Request $request, ExaminationDraft $examination, ExaminationQuestion $question, ExaminationDraftService $service): RedirectResponse
    {
        Gate::authorize('update', $examination);
        $service->updateQuestion($request->user(), $examination, $question, $this->question($request, $question->question_type));

        return back()->with('status', 'Question changes saved.');
    }

    public function destroyQuestion(Request $request, ExaminationDraft $examination, ExaminationQuestion $question, ExaminationDraftService $service): RedirectResponse
    {
        Gate::authorize('update', $examination);
        $service->deleteQuestion($request->user(), $examination, $question);

        return back()->with('status', 'Question removed.');
    }

    public function reorder(Request $request, ExaminationDraft $examination, ExaminationDraftService $service): RedirectResponse
    {
        Gate::authorize('update', $examination);
        $data = $request->validate(['question_ids' => ['required', 'array'], 'question_ids.*' => ['integer', 'distinct']]);
        $service->reorder($request->user(), $examination, $data['question_ids']);

        return back()->with('status', 'Question order saved.');
    }

    public function validateDraft(Request $request, ExaminationDraft $examination, ExaminationDraftService $service): RedirectResponse
    {
        Gate::authorize('update', $examination);
        $service->markReady($request->user(), $examination);

        return back()->with('status', 'Draft passed validation and is ready for submission.');
    }

    public function submit(Request $request, ExaminationDraft $examination, ExaminationDraftService $service): RedirectResponse
    {
        Gate::authorize('submit', $examination);
        $service->submit($request->user(), $examination);

        return back()->with('status', 'Examination submitted for future administrative approval. It is not published or scheduled.');
    }

    /** @return array{academic_offering_id:int,examination_type:string,response_mode:string,title:string,duration_minutes:int,expected_objective_count:int,expected_theory_count:int,expected_total_marks:float} */
    private function createMetadata(Request $request): array
    {
        $request->validate(['academic_offering_id' => ['required', 'integer', 'exists:academic_offerings,id']]);

        return ['academic_offering_id' => $request->integer('academic_offering_id')] + $this->metadata($request);
    }

    /** @return array{examination_type:string,response_mode:string,title:string,duration_minutes:int,expected_objective_count:int,expected_theory_count:int,expected_total_marks:float} */
    private function metadata(Request $request): array
    {
        $data = $request->validate(['examination_type' => ['required', 'string', 'max:40'], 'response_mode' => ['sometimes', Rule::in([ExaminationDraft::RESPONSE_MODE_DIGITAL, ExaminationDraft::RESPONSE_MODE_HYBRID])], 'title' => ['required', 'string', 'max:180'], 'duration_minutes' => ['required', 'integer', 'min:5', 'max:480'], 'expected_objective_count' => ['required', 'integer', 'min:0', 'max:200'], 'expected_theory_count' => ['required', 'integer', 'min:0', 'max:50'], 'expected_total_marks' => ['required', 'numeric', 'min:0.5', 'max:1000']]);

        return [
            'examination_type' => (string) $data['examination_type'],
            'response_mode' => (string) ($data['response_mode'] ?? ExaminationDraft::RESPONSE_MODE_DIGITAL),
            'title' => (string) $data['title'],
            'duration_minutes' => (int) $data['duration_minutes'],
            'expected_objective_count' => (int) $data['expected_objective_count'],
            'expected_theory_count' => (int) $data['expected_theory_count'],
            'expected_total_marks' => (float) $data['expected_total_marks'],
        ];
    }

    /** @return array{parent_question_id:int|null,question_type:string,number_label:string,prompt:string,marks:float,correct_option_key:string|null,options:list<array{option_key:string,content:string}>} */
    private function question(Request $request, ?string $fixedType = null): array
    {
        $data = $request->validate(['parent_question_id' => ['nullable', 'integer'], 'question_type' => [$fixedType === null ? 'required' : 'nullable', Rule::in(['objective', 'theory'])], 'number_label' => ['required', 'string', 'max:24'], 'prompt' => ['required', 'string', 'max:10000'], 'marks' => ['required', 'numeric', 'min:0', 'max:1000'], 'correct_option_key' => ['nullable', 'string', 'max:8'], 'options' => ['nullable', 'array', 'max:8'], 'options.*.option_key' => ['required_with:options', 'string', Rule::in(['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H']), 'distinct'], 'options.*.content' => ['required_with:options', 'string', 'max:5000']]);
        $type = $fixedType ?? (string) $data['question_type'];
        $options = [];
        foreach (is_array($data['options'] ?? null) ? $data['options'] : [] as $option) {
            if (is_array($option)) {
                $options[] = ['option_key' => (string) $option['option_key'], 'content' => (string) $option['content']];
            }
        }
        if ($type === 'objective' && count($options) < 2) {
            throw ValidationException::withMessages([
                'options' => 'Objective questions require at least two options.',
            ]);
        }

        return [
            'parent_question_id' => isset($data['parent_question_id']) ? (int) $data['parent_question_id'] : null,
            'question_type' => $type,
            'number_label' => (string) $data['number_label'],
            'prompt' => (string) $data['prompt'],
            'marks' => (float) $data['marks'],
            'correct_option_key' => $type === 'theory' || ! isset($data['correct_option_key']) ? null : (string) $data['correct_option_key'],
            'options' => $type === 'theory' ? [] : $options,
        ];
    }
}
