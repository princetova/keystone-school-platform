<?php

use App\Models\LibraryBook;
use App\Models\LibraryBookmark;
use App\Models\LibraryReadingProgress;
use App\Models\StudentRecord;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array{manager: User, studentUser: User, student: StudentRecord, otherUser: User, other: StudentRecord} */
function d3Context(): array
{
    $manager = User::factory()->create(['email_verified_at' => now(), 'can_manage_learning_library' => true]);
    $studentUser = User::factory()->create(['email' => 'reader.one@example.test', 'email_verified_at' => now()]);
    $student = StudentRecord::query()->create([
        'student_reference' => 'KS/KJ/26/0001', 'registration_number' => 'KS/KJ/26/0001', 'admission_section' => 'junior', 'admission_year' => 2026, 'registration_sequence' => 1,
        'first_name' => 'Amina', 'last_name' => 'Reader', 'name' => 'Amina Reader', 'email' => $studentUser->email, 'verified_at' => now(), 'verified_by_user_id' => $manager->id, 'user_id' => $studentUser->id, 'activated_at' => now(),
    ]);
    $otherUser = User::factory()->create(['email' => 'reader.two@example.test', 'email_verified_at' => now()]);
    $other = StudentRecord::query()->create([
        'student_reference' => 'KS/KJ/26/0002', 'registration_number' => 'KS/KJ/26/0002', 'admission_section' => 'junior', 'admission_year' => 2026, 'registration_sequence' => 2,
        'first_name' => 'Bola', 'last_name' => 'Reader', 'name' => 'Bola Reader', 'email' => $otherUser->email, 'verified_at' => now(), 'verified_by_user_id' => $manager->id, 'user_id' => $otherUser->id, 'activated_at' => now(),
    ]);

    return compact('manager', 'studentUser', 'student', 'otherUser', 'other');
}

function d3Book(array $context, string $status = LibraryBook::STATUS_DRAFT): LibraryBook
{
    $book = LibraryBook::query()->create([
        'slug' => 'the-river-that-remembered', 'title' => 'The River That Remembered', 'author' => 'Keystone Editorial Studio', 'category' => 'African Literature', 'reading_level' => 'Junior secondary', 'subject' => 'English Language', 'description' => 'An original story about memory, courage and the places that shape us.', 'status' => $status, 'created_by_user_id' => $context['manager']->id, 'updated_by_user_id' => $context['manager']->id, 'published_at' => $status === LibraryBook::STATUS_PUBLISHED ? now() : null,
    ]);
    $book->chapters()->create(['chapter_number' => 1, 'title' => 'The first crossing', 'body' => "The river moved quietly beneath the morning light.\n\nAmina listened before she stepped forward."]);

    return $book;
}

it('lets an authorized staff member create, review and publish an original book', function () {
    $context = d3Context();
    $this->actingAs($context['manager'])->post('/staff/library', ['title' => 'A Small Light', 'author' => 'Keystone Editorial Studio', 'category' => 'Personal Development', 'reading_level' => 'Senior secondary', 'subject' => 'Life Skills', 'description' => 'An original short book.'])->assertRedirect();
    $book = LibraryBook::query()->firstOrFail();
    $this->actingAs($context['manager'])->post("/staff/library/{$book->id}/chapters", ['chapter_number' => 1, 'title' => 'Begin here', 'body' => 'A first chapter with enough approved manuscript text.'])->assertSessionHasNoErrors();
    $this->actingAs($context['manager'])->post("/staff/library/{$book->id}/submit-review")->assertSessionHasNoErrors();
    $this->actingAs($context['manager'])->post("/staff/library/{$book->id}/publish")->assertSessionHasNoErrors();
    expect($book->fresh()->status)->toBe(LibraryBook::STATUS_PUBLISHED)->and($book->events()->count())->toBe(4);
});

it('keeps drafts private and rejects unauthorized library management', function () {
    $context = d3Context();
    $book = d3Book($context);
    $this->actingAs($context['studentUser'])->get('/staff/library')->assertForbidden();
    $this->actingAs($context['studentUser'])->get('/student/library')->assertInertia(fn (Assert $page) => $page->component('student/Library')->where('books.data', []));
    $this->actingAs($context['studentUser'])->get("/student/library/{$book->slug}")->assertForbidden();
});

it('exposes only published books with search filters and a truthful empty state', function () {
    $context = d3Context();
    d3Book($context, LibraryBook::STATUS_PUBLISHED);
    $second = LibraryBook::query()->create(['slug' => 'science-in-the-garden', 'title' => 'Science in the Garden', 'author' => 'Keystone Lab', 'category' => 'Science', 'status' => LibraryBook::STATUS_PUBLISHED, 'published_at' => now(), 'created_by_user_id' => $context['manager']->id, 'updated_by_user_id' => $context['manager']->id]);
    $second->chapters()->create(['chapter_number' => 1, 'title' => 'Seeds', 'body' => 'A chapter about seeds and patient observation in a garden.']);
    $this->actingAs($context['studentUser'])->get('/student/library?search=garden')->assertInertia(fn (Assert $page) => $page->component('student/Library')->has('books.data', 1)->where('books.data.0.title', 'Science in the Garden'));
    $this->actingAs($context['studentUser'])->get('/student/library?search=missing')->assertInertia(fn (Assert $page) => $page->component('student/Library')->where('books.data', []));
});

it('persists progress bookmarks and bookshelf per student while keeping reader navigation authorized', function () {
    $context = d3Context();
    $book = d3Book($context, LibraryBook::STATUS_PUBLISHED);
    $chapter = $book->chapters()->firstOrFail();
    $this->actingAs($context['studentUser'])->get("/student/library/{$book->slug}")->assertInertia(fn (Assert $page) => $page->component('student/LibraryBook')->where('progress', null)->where('on_bookshelf', false));
    $this->actingAs($context['studentUser'])->post("/student/library/{$book->slug}/progress", ['chapter_id' => $chapter->id, 'position' => 1, 'progress_percent' => 50])->assertSessionHasNoErrors();
    $this->actingAs($context['studentUser'])->post("/student/library/{$book->slug}/bookmarks", ['chapter_id' => $chapter->id, 'position' => 1, 'label' => 'Return here'])->assertSessionHasNoErrors();
    $this->actingAs($context['studentUser'])->post("/student/library/{$book->slug}/bookshelf")->assertSessionHasNoErrors();
    expect(LibraryReadingProgress::query()->where('student_record_id', $context['student']->id)->value('progress_percent'))->toBe('50.00')->and(LibraryBookmark::query()->where('student_record_id', $context['student']->id)->count())->toBe(1)->and($context['student']->libraryBookshelf()->count())->toBe(1);
    $this->actingAs($context['otherUser'])->get("/student/library/{$book->slug}")->assertInertia(fn (Assert $page) => $page->where('progress', null)->where('bookmarks', []));
});

it('validates cover images and keeps them in private storage', function () {
    Storage::fake('local');
    $context = d3Context();
    $book = d3Book($context);
    $this->actingAs($context['manager'])->post("/staff/library/{$book->id}/cover", ['cover' => UploadedFile::fake()->create('not-an-image.pdf', 20, 'application/pdf')])->assertSessionHasErrors('cover');
    $this->actingAs($context['manager'])->post("/staff/library/{$book->id}/cover", ['cover' => UploadedFile::fake()->image('cover.png', 400, 600)])->assertSessionHasNoErrors();
    expect($book->fresh()->cover_path)->not->toBeNull();
    Storage::disk('local')->assertExists($book->fresh()->cover_path);
});

it('serves a published cover only to an activated student through the protected route', function () {
    Storage::fake('local');
    $context = d3Context();
    $book = d3Book($context, LibraryBook::STATUS_PUBLISHED);
    $path = 'library/'.$book->id.'/cover/cover.png';
    Storage::disk('local')->put($path, 'png-bytes');
    $book->update(['cover_path' => $path, 'cover_mime_type' => 'image/png']);

    $this->actingAs($context['studentUser'])->get("/student/library/{$book->slug}/cover")
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png');
    $this->actingAs($context['otherUser'])->get("/student/library/{$book->slug}/cover")->assertOk();
});
