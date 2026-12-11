<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('can_review_lessons')->default(false);
            $table->boolean('can_publish_lessons')->default(false);
        });

        Schema::create('lessons', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('teaching_assignment_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_offering_id')->constrained()->restrictOnDelete();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->string('term', 80);
            $table->string('title', 180);
            $table->string('topic', 180);
            $table->string('subtopic', 180)->nullable();
            $table->unsignedSmallInteger('lesson_sequence')->nullable();
            $table->unsignedSmallInteger('estimated_duration_minutes')->nullable();
            $table->string('state', 32)->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by_user_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['teacher_record_id', 'state']);
            $table->index(['academic_offering_id', 'state']);
        });

        Schema::create('lesson_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->json('content');
            $table->string('state', 32)->default('draft');
            $table->text('review_feedback')->nullable();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('published_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->unique(['lesson_id', 'version_number']);
            $table->index(['lesson_id', 'state']);
        });

        Schema::create('lesson_resources', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_version_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('uploaded_by_user_id')->constrained('users')->restrictOnDelete();
            $table->string('original_name', 255);
            $table->string('stored_path')->nullable()->unique();
            $table->string('external_url', 2048)->nullable();
            $table->string('mime_type', 120)->nullable();
            $table->unsignedBigInteger('size_bytes')->nullable();
            $table->string('resource_type', 24)->default('file');
            $table->timestamps();
            $table->index(['lesson_id', 'lesson_version_id']);
        });

        Schema::create('lesson_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->string('from_state', 32)->nullable();
            $table->string('to_state', 32)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');
            $table->index(['lesson_id', 'created_at']);
        });

        Schema::create('student_lesson_progress', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('lesson_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_record_id')->constrained()->cascadeOnDelete();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(['lesson_id', 'student_record_id']);
            $table->index(['student_record_id', 'completed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_lesson_progress');
        Schema::dropIfExists('lesson_events');
        Schema::dropIfExists('lesson_resources');
        Schema::dropIfExists('lesson_versions');
        Schema::dropIfExists('lessons');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['can_review_lessons', 'can_publish_lessons']);
        });
    }
};
