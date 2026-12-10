<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Library\SaveLibraryProgressRequest;
use App\Http\Requests\Library\ToggleLibraryBookmarkRequest;
use App\Models\LibraryBook;
use App\Models\LibraryBookmark;
use App\Models\LibraryChapter;
use App\Services\LearningLibraryService;
use App\Services\StudentAcademicWorkspaceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class LibraryController extends Controller
{
    public function index(Request $request, LearningLibraryService $library, StudentAcademicWorkspaceService $academics): Response
    {
        $student = $library->student($request->user());
        $context = $academics->resolve($request->user());
        $catalogue = $library->catalogue($student, $request->only(['search', 'category', 'reading_level', 'subject']));

        return Inertia::render('student/Library', [
            'student' => $academics->identity($context['record']),
            'academic_context' => $academics->academicContext($context['enrollment']),
            'books' => $catalogue,
            'filters' => $request->only(['search', 'category', 'reading_level', 'subject']),
            'categories' => LibraryBook::query()->published()->distinct()->orderBy('category')->pluck('category')->values(),
            'reading_levels' => LibraryBook::query()->published()->whereNotNull('reading_level')->distinct()->orderBy('reading_level')->pluck('reading_level')->values(),
        ]);
    }

    public function show(Request $request, LibraryBook $book, LearningLibraryService $library, StudentAcademicWorkspaceService $academics): Response
    {
        $student = $library->student($request->user());
        Gate::forUser($request->user())->authorize('viewAsStudent', $book);
        $context = $academics->resolve($request->user());
        $book->load('chapters');
        $progress = $student->libraryProgress()->where('library_book_id', $book->id)->with('lastChapter')->first();
        $bookmarks = LibraryBookmark::query()->with('chapter:id,chapter_number,title')->where('student_record_id', $student->id)->where('library_book_id', $book->id)->latest()->get();

        return Inertia::render('student/LibraryBook', [
            'student' => $academics->identity($context['record']),
            'academic_context' => $academics->academicContext($context['enrollment']),
            'book' => $this->readerPayload($book),
            'progress' => $progress === null ? null : [
                'chapter_id' => $progress->last_chapter_id, 'position' => $progress->last_position,
                'progress_percent' => (float) $progress->progress_percent,
            ],
            'bookmarks' => $bookmarks->map(fn (LibraryBookmark $bookmark): array => [
                'id' => $bookmark->id, 'chapter_id' => $bookmark->library_chapter_id,
                'chapter_number' => $bookmark->chapter->chapter_number, 'position' => $bookmark->position,
                'label' => $bookmark->label,
            ])->values(),
            'on_bookshelf' => $student->libraryBookshelf()->where('library_book_id', $book->id)->exists(),
        ]);
    }

    public function cover(Request $request, LibraryBook $book, LearningLibraryService $library): BinaryFileResponse
    {
        $library->student($request->user());
        Gate::forUser($request->user())->authorize('viewAsStudent', $book);
        abort_unless($book->cover_path !== null && Storage::disk('local')->exists($book->cover_path), 404);

        return response()->file(Storage::disk('local')->path($book->cover_path), [
            'Content-Type' => $book->cover_mime_type ?: 'application/octet-stream',
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    public function progress(SaveLibraryProgressRequest $request, LibraryBook $book, LearningLibraryService $library): RedirectResponse
    {
        $student = $library->student($request->user());
        Gate::forUser($request->user())->authorize('viewAsStudent', $book);
        $chapter = LibraryChapter::query()->findOrFail((int) $request->validated('chapter_id'));
        $library->saveProgress($student, $book, $chapter, (int) ($request->validated('position') ?? 0), (float) $request->validated('progress_percent'));

        return back()->with('status', 'Reading progress saved.');
    }

    public function bookmark(ToggleLibraryBookmarkRequest $request, LibraryBook $book, LearningLibraryService $library): RedirectResponse
    {
        $student = $library->student($request->user());
        Gate::forUser($request->user())->authorize('viewAsStudent', $book);
        $chapter = LibraryChapter::query()->findOrFail((int) $request->validated('chapter_id'));
        $active = $library->toggleBookmark($student, $book, $chapter, (int) ($request->validated('position') ?? 0), $request->validated('label'));

        return back()->with('status', $active ? 'Reading position bookmarked.' : 'Bookmark removed.');
    }

    public function bookshelf(Request $request, LibraryBook $book, LearningLibraryService $library): RedirectResponse
    {
        $student = $library->student($request->user());
        Gate::forUser($request->user())->authorize('viewAsStudent', $book);
        $active = $library->addToBookshelf($student, $book);

        return back()->with('status', $active ? 'Added to your bookshelf.' : 'Removed from your bookshelf.');
    }

    /** @return array<string, mixed> */
    private function readerPayload(LibraryBook $book): array
    {
        return [
            'id' => $book->id, 'slug' => $book->slug, 'title' => $book->title, 'author' => $book->author,
            'category' => $book->category, 'reading_level' => $book->reading_level, 'subject' => $book->subject,
            'description' => $book->description,
            'cover_url' => $book->cover_path === null ? null : route('student.library.cover', $book),
            'chapters' => $book->chapters->map(fn (LibraryChapter $chapter): array => [
                'id' => $chapter->id, 'chapter_number' => $chapter->chapter_number,
                'title' => $chapter->title, 'body' => $chapter->body,
            ])->values(),
        ];
    }
}
