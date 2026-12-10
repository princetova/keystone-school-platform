<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Practice\StorePracticeQuestionRequest;
use App\Http\Requests\Practice\UpdatePracticeQuestionRequest;
use App\Models\PracticeQuestion;
use App\Models\PracticeQuestionEvent;
use App\Models\SchoolGrade;
use App\Models\Subject;
use App\Services\PracticeCentreService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class PracticeQuestionController extends Controller
{
    public function index(Request $request): Response
    {
        $questions = PracticeQuestion::query()->with(['schoolGrade:id,name', 'subject:id,name', 'currentVersion'])->latest('updated_at')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->paginate(20)->withQueryString();
        $questions->setCollection($questions->getCollection()->map(fn (PracticeQuestion $question): array => $this->summary($question)));

        return Inertia::render('staff/practice/Index', [
            'questions' => $questions,
            'active_status' => $request->string('status')->toString() ?: null,
            'status' => $request->session()->get('status'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('staff/practice/Editor', ['question' => null, ...$this->options()]);
    }

    public function store(StorePracticeQuestionRequest $request, PracticeCentreService $practice): RedirectResponse
    {
        $question = $practice->createQuestion($request->user(), $request->validated());
        return to_route('staff.practice.edit', $question)->with('status', 'Practice question draft created.');
    }

    public function edit(PracticeQuestion $question): Response
    {
        $question->load(['schoolGrade:id,name', 'subject:id,name', 'currentVersion.options', 'events.actor:id,name']);
        return Inertia::render('staff/practice/Editor', ['question' => $this->editorPayload($question), ...$this->options()]);
    }

    public function update(UpdatePracticeQuestionRequest $request, PracticeQuestion $question, PracticeCentreService $practice): RedirectResponse
    {
        $practice->updateQuestion($question, $request->user(), $request->validated());
        return back()->with('status', 'Practice question draft saved as a new version.');
    }

    public function submitReview(Request $request, PracticeQuestion $question, PracticeCentreService $practice): RedirectResponse
    {
        $practice->submitReview($question, $request->user());
        return back()->with('status', 'Practice question submitted for approval.');
    }

    public function publish(Request $request, PracticeQuestion $question, PracticeCentreService $practice): RedirectResponse
    {
        $practice->publish($question, $request->user());
        return back()->with('status', 'Practice question published for eligible students.');
    }

    public function archive(Request $request, PracticeQuestion $question, PracticeCentreService $practice): RedirectResponse
    {
        $practice->archive($question, $request->user());
        return to_route('staff.practice.index')->with('status', 'Practice question archived.');
    }

    public function preview(PracticeQuestion $question): Response
    {
        $question->load(['schoolGrade:id,name', 'subject:id,name', 'currentVersion.options']);
        return Inertia::render('staff/practice/Preview', ['question' => $this->previewPayload($question)]);
    }

    /** @return array{grades:array<int,array{id:int,name:string}>,subjects:array<int,array{id:int,name:string}>} */
    private function options(): array
    {
        return [
            'grades' => SchoolGrade::query()->where('is_active', true)->orderBy('sort_order')->orderBy('name')->get(['id', 'name'])->map(fn (SchoolGrade $grade): array => ['id' => $grade->id, 'name' => $grade->name])->all(),
            'subjects' => Subject::query()->where('is_active', true)->orderBy('name')->get(['id', 'name'])->map(fn (Subject $subject): array => ['id' => $subject->id, 'name' => $subject->name])->all(),
        ];
    }

    /** @return array<string,mixed> */
    private function summary(PracticeQuestion $question): array
    {
        return [
            'id' => $question->id, 'grade' => $question->schoolGrade->name, 'subject' => $question->subject->name,
            'topic' => $question->topic, 'difficulty' => $question->difficulty, 'collection_name' => $question->collection_name,
            'source_label' => $question->source_label, 'status' => $question->status,
            'version_number' => $question->currentVersion->version_number, 'updated_at' => $question->updated_at?->toIso8601String(),
        ];
    }

    /** @return array<string,mixed> */
    private function editorPayload(PracticeQuestion $question): array
    {
        $version = $question->currentVersion;
        return [
            ...$this->summary($question), 'school_grade_id' => $question->school_grade_id, 'subject_id' => $question->subject_id,
            'question_type' => $question->question_type, 'source_type' => $question->source_type,
            'source_reference' => $question->source_reference, 'rights_verified' => $question->rights_verified_at !== null,
            'prompt' => $version?->prompt, 'explanation' => $version?->explanation, 'correct_option_key' => $version?->correct_option_key,
            'options' => $version?->options->map(fn ($option): array => ['option_key' => $option->option_key, 'content' => $option->content])->values()->all() ?? [],
            'events' => $question->events->map(fn (PracticeQuestionEvent $event): array => ['action' => $event->action, 'from_status' => $event->from_status, 'to_status' => $event->to_status, 'version_number' => $event->version_number, 'actor' => $event->actor?->name, 'created_at' => $event->created_at->toIso8601String()])->values()->all(),
        ];
    }

    /** @return array<string,mixed> */
    private function previewPayload(PracticeQuestion $question): array
    {
        $version = $question->currentVersion;
        return [
            'grade' => $question->schoolGrade->name, 'subject' => $question->subject->name, 'topic' => $question->topic,
            'difficulty' => $question->difficulty, 'collection_name' => $question->collection_name, 'source_label' => $question->source_label,
            'prompt' => $version->prompt, 'explanation' => $version->explanation, 'correct_option_key' => $version->correct_option_key,
            'options' => $version->options->map(fn ($option): array => ['option_key' => $option->option_key, 'content' => $option->content])->values()->all(),
        ];
    }
}
