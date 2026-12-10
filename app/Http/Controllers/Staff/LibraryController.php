<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Library\StoreLibraryBookRequest;
use App\Http\Requests\Library\StoreLibraryChapterRequest;
use App\Http\Requests\Library\StoreLibraryCoverRequest;
use App\Models\LibraryBook;
use App\Models\LibraryChapter;
use App\Services\LearningLibraryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

final class LibraryController extends Controller
{
    public function index(Request $request): Response
    {
        $books = LibraryBook::query()->withCount('chapters')->latest('updated_at')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->paginate(20)->withQueryString();

        $books->setCollection($books->getCollection()->map(fn (LibraryBook $book): array => $this->summary($book)));

        return Inertia::render('staff/library/Index', [
            'books' => $books,
            'active_status' => $request->string('status')->toString() ?: null,
            'status' => $request->session()->get('status'),
        ]);
    }

    public function create(Request $request): Response
    {
        return Inertia::render('staff/library/Editor', [
            'book' => null,
            'status' => $request->session()->get('status'),
        ]);
    }

    public function store(StoreLibraryBookRequest $request, LearningLibraryService $library): RedirectResponse
    {
        $book = $library->createBook($request->user(), $request->validated());

        return to_route('staff.library.edit', $book)->with('status', 'Library draft created.');
    }

    public function edit(Request $request, LibraryBook $book): Response
    {
        $book->load(['chapters', 'events.actor:id,name']);

        return Inertia::render('staff/library/Editor', [
            'book' => $this->editorPayload($book),
            'status' => $request->session()->get('status'),
        ]);
    }

    public function update(StoreLibraryBookRequest $request, LibraryBook $book, LearningLibraryService $library): RedirectResponse
    {
        $library->updateBook($book, $request->user(), $request->validated());

        return back()->with('status', 'Library draft saved.');
    }

    public function cover(StoreLibraryCoverRequest $request, LibraryBook $book, LearningLibraryService $library): RedirectResponse
    {
        $library->uploadCover($book, $request->user(), $request->file('cover'));

        return back()->with('status', 'Cover image stored privately.');
    }

    public function storeChapter(StoreLibraryChapterRequest $request, LibraryBook $book, LearningLibraryService $library): RedirectResponse
    {
        $library->saveChapter($book, $request->user(), null, $request->validated());

        return back()->with('status', 'Chapter saved.');
    }

    public function updateChapter(StoreLibraryChapterRequest $request, LibraryBook $book, LibraryChapter $chapter, LearningLibraryService $library): RedirectResponse
    {
        $library->saveChapter($book, $request->user(), $chapter, $request->validated());

        return back()->with('status', 'Chapter updated.');
    }

    public function destroyChapter(Request $request, LibraryBook $book, LibraryChapter $chapter, LearningLibraryService $library): RedirectResponse
    {
        $library->deleteChapter($book, $chapter, $request->user());

        return back()->with('status', 'Chapter removed.');
    }

    public function submitReview(Request $request, LibraryBook $book, LearningLibraryService $library): RedirectResponse
    {
        $library->submitForReview($book, $request->user());

        return back()->with('status', 'Manuscript submitted for editorial review.');
    }

    public function publish(Request $request, LibraryBook $book, LearningLibraryService $library): RedirectResponse
    {
        $library->publish($book, $request->user());

        return back()->with('status', 'Original Keystone publication is now live for students.');
    }

    public function archive(Request $request, LibraryBook $book, LearningLibraryService $library): RedirectResponse
    {
        $library->archive($book, $request->user());

        return to_route('staff.library.index')->with('status', 'Publication archived.');
    }

    public function preview(LibraryBook $book): Response
    {
        $book->load('chapters');

        return Inertia::render('staff/library/Preview', [
            'book' => $this->readerPayload($book),
            'preview' => true,
        ]);
    }

    /** @return array<string, mixed> */
    private function summary(LibraryBook $book): array
    {
        return [
            'id' => $book->id, 'title' => $book->title, 'slug' => $book->slug,
            'author' => $book->author, 'category' => $book->category,
            'reading_level' => $book->reading_level, 'status' => $book->status,
            'chapters_count' => (int) ($book->chapters_count ?? $book->chapters()->count()),
            'published_at' => $book->published_at?->toIso8601String(),
            'updated_at' => $book->updated_at?->toIso8601String(),
        ];
    }

    /** @return array<string, mixed> */
    private function editorPayload(LibraryBook $book): array
    {
        return [
            ...$this->summary($book), 'description' => $book->description, 'subject' => $book->subject,
            'cover_name' => $book->cover_original_name,
            'chapters' => $book->chapters->map(fn (LibraryChapter $chapter): array => [
                'id' => $chapter->id, 'chapter_number' => $chapter->chapter_number,
                'title' => $chapter->title, 'body' => $chapter->body,
            ])->values(),
            'events' => $book->events->map(fn ($event): array => [
                'action' => $event->action, 'from_status' => $event->from_status,
                'to_status' => $event->to_status, 'actor' => $event->actor?->name,
                'created_at' => $event->created_at->toIso8601String(),
            ])->values(),
        ];
    }

    /** @return array<string, mixed> */
    private function readerPayload(LibraryBook $book): array
    {
        return [
            'id' => $book->id, 'slug' => $book->slug, 'title' => $book->title,
            'author' => $book->author, 'category' => $book->category,
            'reading_level' => $book->reading_level, 'subject' => $book->subject,
            'description' => $book->description,
            'chapters' => $book->chapters->map(fn (LibraryChapter $chapter): array => [
                'id' => $chapter->id, 'chapter_number' => $chapter->chapter_number,
                'title' => $chapter->title, 'body' => $chapter->body,
            ])->values(),
        ];
    }
}
