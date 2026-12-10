<?php

namespace App\Services;

use App\Models\LibraryBook;
use App\Models\LibraryBookEvent;
use App\Models\LibraryBookmark;
use App\Models\LibraryBookshelf;
use App\Models\LibraryChapter;
use App\Models\LibraryReadingProgress;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

final class LearningLibraryService
{
    public function staff(User $user): void
    {
        Gate::forUser($user)->authorize('manage-learning-library');
    }

    public function student(User $user): StudentRecord
    {
        $student = StudentRecord::query()
            ->where('user_id', $user->id)
            ->whereNotNull('activated_at')
            ->first();
        abort_if($student === null, 403, 'This workspace requires an activated student account.');
        Gate::forUser($user)->authorize('view', $student);

        return $student;
    }

    /** @param array<string, mixed> $data */
    public function createBook(User $actor, array $data): LibraryBook
    {
        $this->staff($actor);

        return DB::transaction(function () use ($actor, $data): LibraryBook {
            $book = LibraryBook::query()->create([
                ...$this->bookFields($data),
                'slug' => $this->uniqueSlug((string) $data['title']),
                'status' => LibraryBook::STATUS_DRAFT,
                'created_by_user_id' => $actor->id,
                'updated_by_user_id' => $actor->id,
            ]);
            $this->event($book, $actor, 'created', null, LibraryBook::STATUS_DRAFT);

            return $book;
        });
    }

    /** @param array<string, mixed> $data */
    public function updateBook(LibraryBook $book, User $actor, array $data): LibraryBook
    {
        $this->staff($actor);
        $this->ensureEditable($book);
        $book->update([...$this->bookFields($data), 'updated_by_user_id' => $actor->id]);
        $this->event($book, $actor, 'updated', $book->status, $book->status);

        return $book->refresh();
    }

    public function uploadCover(LibraryBook $book, User $actor, UploadedFile $file): LibraryBook
    {
        $this->staff($actor);
        $this->ensureEditable($book);
        $extension = $file->extension() ?: 'bin';
        $path = $file->storeAs("library/{$book->id}/cover", Str::uuid().'.'.$extension, 'local');
        if (! is_string($path)) {
            throw new RuntimeException('The cover image could not be stored.');
        }

        $oldPath = $book->cover_path;
        $book->update([
            'cover_path' => $path,
            'cover_original_name' => $file->getClientOriginalName(),
            'cover_mime_type' => (string) $file->getMimeType(),
            'cover_size_bytes' => $file->getSize(),
            'updated_by_user_id' => $actor->id,
        ]);
        if ($oldPath !== null) {
            Storage::disk('local')->delete($oldPath);
        }
        $this->event($book, $actor, 'cover_uploaded', $book->status, $book->status);

        return $book->refresh();
    }

    /** @param array<string, mixed> $data */
    public function saveChapter(LibraryBook $book, User $actor, ?LibraryChapter $chapter, array $data): LibraryChapter
    {
        $this->staff($actor);
        $this->ensureEditable($book);
        if ($chapter !== null) {
            abort_unless($chapter->library_book_id === $book->id, 404);
            $chapter->update([
                'chapter_number' => (int) $data['chapter_number'],
                'title' => trim((string) $data['title']),
                'body' => trim((string) $data['body']),
            ]);
        } else {
            $chapter = $book->chapters()->create([
                'chapter_number' => (int) $data['chapter_number'],
                'title' => trim((string) $data['title']),
                'body' => trim((string) $data['body']),
            ]);
        }
        $book->update(['updated_by_user_id' => $actor->id]);
        $this->event($book, $actor, 'chapter_saved', $book->status, $book->status, ['chapter_id' => $chapter->id]);

        return $chapter->refresh();
    }

    public function deleteChapter(LibraryBook $book, LibraryChapter $chapter, User $actor): void
    {
        $this->staff($actor);
        $this->ensureEditable($book);
        abort_unless($chapter->library_book_id === $book->id, 404);
        $chapter->delete();
        $this->event($book, $actor, 'chapter_deleted', $book->status, $book->status, ['chapter_id' => $chapter->id]);
    }

    public function submitForReview(LibraryBook $book, User $actor): LibraryBook
    {
        $this->staff($actor);
        $this->ensureEditable($book);
        if ($book->chapters()->count() === 0) {
            throw ValidationException::withMessages(['book' => 'Add at least one chapter before review.']);
        }
        $from = $book->status;
        $book->update(['status' => LibraryBook::STATUS_REVIEW, 'updated_by_user_id' => $actor->id, 'reviewed_by_user_id' => null]);
        $this->event($book, $actor, 'submitted_for_review', $from, LibraryBook::STATUS_REVIEW);

        return $book->refresh();
    }

    public function publish(LibraryBook $book, User $actor): LibraryBook
    {
        $this->staff($actor);
        if ($book->status !== LibraryBook::STATUS_REVIEW) {
            throw ValidationException::withMessages(['book' => 'Only a reviewed manuscript can be published.']);
        }
        if ($book->chapters()->count() === 0) {
            throw ValidationException::withMessages(['book' => 'A publication requires at least one chapter.']);
        }
        $from = $book->status;
        $book->update([
            'status' => LibraryBook::STATUS_PUBLISHED,
            'published_at' => now(),
            'published_by_user_id' => $actor->id,
            'reviewed_by_user_id' => $actor->id,
            'updated_by_user_id' => $actor->id,
        ]);
        $this->event($book, $actor, 'published', $from, LibraryBook::STATUS_PUBLISHED);

        return $book->refresh();
    }

    public function archive(LibraryBook $book, User $actor): LibraryBook
    {
        $this->staff($actor);
        if ($book->status === LibraryBook::STATUS_ARCHIVED) {
            return $book;
        }
        $from = $book->status;
        $book->update(['status' => LibraryBook::STATUS_ARCHIVED, 'archived_at' => now(), 'updated_by_user_id' => $actor->id]);
        $this->event($book, $actor, 'archived', $from, LibraryBook::STATUS_ARCHIVED);

        return $book->refresh();
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function catalogue(StudentRecord $student, array $filters = []): array
    {
        $query = LibraryBook::query()->published()->withCount('chapters');
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(fn ($nested) => $nested
                ->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")
                ->orWhere('category', 'like', "%{$search}%"));
        }
        foreach (['category', 'reading_level', 'subject'] as $field) {
            $value = trim((string) ($filters[$field] ?? ''));
            if ($value !== '') {
                $query->where($field, $value);
            }
        }
        $catalogue = $query->latest('published_at')->paginate(12)->withQueryString();
        $progress = LibraryReadingProgress::query()->where('student_record_id', $student->id)
            ->whereIn('library_book_id', $catalogue->getCollection()->pluck('id'))->get()->keyBy('library_book_id');
        $shelf = LibraryBookshelf::query()->where('student_record_id', $student->id)
            ->whereIn('library_book_id', $catalogue->getCollection()->pluck('id'))->pluck('library_book_id')->all();
        $catalogue->setCollection($catalogue->getCollection()->map(function (LibraryBook $book) use ($progress, $shelf): LibraryBook {
            $book->setAttribute('student_progress', $progress->get($book->id));
            $book->setAttribute('on_bookshelf', in_array($book->id, $shelf, true));

            return $book;
        }));

        $payload = $catalogue->toArray();
        $payload['data'] = $catalogue->getCollection()->map(fn (LibraryBook $book): array => [
            'id' => $book->id,
            'slug' => $book->slug,
            'title' => $book->title,
            'author' => $book->author,
            'category' => $book->category,
            'reading_level' => $book->reading_level,
            'subject' => $book->subject,
            'description' => $book->description,
            'cover_url' => $book->cover_path === null ? null : route('student.library.cover', $book),
            'chapters_count' => (int) $book->chapters_count,
            'progress_percent' => $book->getAttribute('student_progress') instanceof LibraryReadingProgress ? (float) $book->getAttribute('student_progress')->progress_percent : 0,
            'on_bookshelf' => (bool) $book->getAttribute('on_bookshelf'),
        ])->values()->all();

        return $payload;
    }

    /** @return SupportCollection<int, LibraryBook> */
    public function bookshelf(StudentRecord $student): SupportCollection
    {
        return LibraryBookshelf::query()->with('book')->where('student_record_id', $student->id)->latest('created_at')->get()->pluck('book');
    }

    /** @return Collection<int, LibraryReadingProgress> */
    public function history(StudentRecord $student): Collection
    {
        return LibraryReadingProgress::query()->with('book')->where('student_record_id', $student->id)->whereNotNull('last_read_at')->latest('last_read_at')->limit(12)->get();
    }

    public function saveProgress(StudentRecord $student, LibraryBook $book, LibraryChapter $chapter, int $position, float $percent): LibraryReadingProgress
    {
        abort_unless($chapter->library_book_id === $book->id, 404);
        $percent = max(0, min(100, $percent));

        return DB::transaction(function () use ($student, $book, $chapter, $position, $percent): LibraryReadingProgress {
            $progress = LibraryReadingProgress::query()->firstOrNew(['student_record_id' => $student->id, 'library_book_id' => $book->id]);
            $progress->fill([
                'last_chapter_id' => $chapter->id,
                'last_position' => max(0, $position),
                'progress_percent' => $percent,
                'started_at' => $progress->started_at ?? now(),
                'last_read_at' => now(),
                'completed_at' => $percent >= 100 ? ($progress->completed_at ?? now()) : null,
            ])->save();

            return $progress->refresh();
        }, attempts: 3);
    }

    public function toggleBookmark(StudentRecord $student, LibraryBook $book, LibraryChapter $chapter, int $position, ?string $label): bool
    {
        abort_unless($chapter->library_book_id === $book->id, 404);
        $bookmark = LibraryBookmark::query()->where([
            'student_record_id' => $student->id, 'library_chapter_id' => $chapter->id, 'position' => max(0, $position),
        ])->first();
        if ($bookmark !== null) {
            $bookmark->delete();

            return false;
        }
        LibraryBookmark::query()->create([
            'student_record_id' => $student->id, 'library_book_id' => $book->id,
            'library_chapter_id' => $chapter->id, 'position' => max(0, $position), 'label' => $label === null ? null : trim($label),
        ]);

        return true;
    }

    public function addToBookshelf(StudentRecord $student, LibraryBook $book): bool
    {
        $existing = LibraryBookshelf::query()->where(['student_record_id' => $student->id, 'library_book_id' => $book->id])->first();
        if ($existing !== null) {
            $existing->delete();

            return false;
        }
        LibraryBookshelf::query()->create(['student_record_id' => $student->id, 'library_book_id' => $book->id, 'created_at' => now()]);

        return true;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function bookFields(array $data): array
    {
        return [
            'title' => trim((string) $data['title']),
            'author' => trim((string) $data['author']),
            'category' => trim((string) $data['category']),
            'reading_level' => blank($data['reading_level'] ?? null) ? null : trim((string) $data['reading_level']),
            'subject' => blank($data['subject'] ?? null) ? null : trim((string) $data['subject']),
            'description' => blank($data['description'] ?? null) ? null : trim((string) $data['description']),
        ];
    }

    private function ensureEditable(LibraryBook $book): void
    {
        if ($book->status === LibraryBook::STATUS_ARCHIVED || $book->status === LibraryBook::STATUS_PUBLISHED) {
            throw ValidationException::withMessages(['book' => 'Published and archived books are locked. Create a new revision for future editorial changes.']);
        }
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'keystone-publication';
        $slug = $base;
        $suffix = 2;
        while (LibraryBook::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    /** @param array<string, mixed>|null $context */
    private function event(LibraryBook $book, User $actor, string $action, ?string $from, ?string $to, ?array $context = null): void
    {
        LibraryBookEvent::query()->create([
            'library_book_id' => $book->id, 'actor_user_id' => $actor->id, 'action' => $action,
            'from_status' => $from, 'to_status' => $to, 'context' => $context, 'created_at' => now(),
        ]);
    }
}
