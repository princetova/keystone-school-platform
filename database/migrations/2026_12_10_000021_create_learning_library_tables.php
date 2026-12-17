<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('can_manage_learning_library')->default(false)->index();
        });

        Schema::create('library_books', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title', 180);
            $table->string('author', 160);
            $table->string('category', 80);
            $table->string('reading_level', 80)->nullable();
            $table->string('subject', 120)->nullable();
            $table->string('description', 500)->nullable();
            $table->string('status', 24)->default('draft');
            $table->string('cover_path')->nullable();
            $table->string('cover_original_name')->nullable();
            $table->string('cover_mime_type', 120)->nullable();
            $table->unsignedBigInteger('cover_size_bytes')->nullable();
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'category']);
            $table->index(['status', 'reading_level']);
        });

        Schema::create('library_chapters', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('library_book_id')->constrained('library_books')->cascadeOnDelete();
            $table->unsignedInteger('chapter_number');
            $table->string('title', 180);
            $table->longText('body');
            $table->timestamps();

            $table->unique(['library_book_id', 'chapter_number']);
            $table->index(['library_book_id', 'chapter_number']);
        });

        Schema::create('library_book_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('library_book_id')->constrained('library_books')->restrictOnDelete();
            $table->foreignId('actor_user_id')->constrained('users')->restrictOnDelete();
            $table->string('action', 60);
            $table->string('from_status', 24)->nullable();
            $table->string('to_status', 24)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['library_book_id', 'action']);
        });

        Schema::create('library_reading_progress', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('library_book_id')->constrained('library_books')->cascadeOnDelete();
            $table->foreignId('last_chapter_id')->nullable()->constrained('library_chapters')->nullOnDelete();
            $table->unsignedInteger('last_position')->default(0);
            $table->decimal('progress_percent', 5, 2)->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('last_read_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->unique(['student_record_id', 'library_book_id'], 'library_reading_progress_student_record_id_li_ae9ea2ed6d');
            $table->index(['student_record_id', 'last_read_at']);
        });

        Schema::create('library_bookmarks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('library_book_id')->constrained('library_books')->cascadeOnDelete();
            $table->foreignId('library_chapter_id')->constrained('library_chapters')->cascadeOnDelete();
            $table->unsignedInteger('position')->default(0);
            $table->string('label', 120)->nullable();
            $table->timestamps();

            $table->unique(['student_record_id', 'library_chapter_id', 'position'], 'library_bookmarks_student_record_id_library_c_5b5d44f18a');
            $table->index(['student_record_id', 'library_book_id']);
        });

        Schema::create('library_bookshelves', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('library_book_id')->constrained('library_books')->cascadeOnDelete();
            $table->timestamp('created_at');

            $table->unique(['student_record_id', 'library_book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_bookshelves');
        Schema::dropIfExists('library_bookmarks');
        Schema::dropIfExists('library_reading_progress');
        Schema::dropIfExists('library_book_events');
        Schema::dropIfExists('library_chapters');
        Schema::dropIfExists('library_books');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['can_manage_learning_library']);
            $table->dropColumn('can_manage_learning_library');
        });
    }
};
