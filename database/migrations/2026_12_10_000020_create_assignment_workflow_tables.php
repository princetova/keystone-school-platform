<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teaching_assignment_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_offering_id')->constrained()->restrictOnDelete();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->string('term', 80);
            $table->string('title', 180);
            $table->text('instructions');
            $table->decimal('maximum_marks', 8, 2);
            $table->timestamp('due_at');
            $table->string('state', 24)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by_user_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['teacher_record_id', 'state']);
            $table->index(['academic_offering_id', 'state', 'due_at']);
        });

        Schema::create('assignment_materials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by_user_id')->constrained('users')->restrictOnDelete();
            $table->string('original_name');
            $table->string('stored_path')->unique();
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size_bytes');
            $table->timestamps();
        });

        Schema::create('assignment_eligibilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_enrollment_id')->constrained()->restrictOnDelete();
            $table->timestamp('created_at');

            $table->unique(['assignment_id', 'student_record_id']);
        });

        Schema::create('assignment_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->restrictOnDelete();
            $table->foreignId('assignment_eligibility_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_session_id')->constrained()->restrictOnDelete();
            $table->text('typed_response')->nullable();
            $table->string('status', 24)->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->text('feedback')->nullable();
            $table->decimal('awarded_marks', 8, 2)->nullable();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('review_saved_at')->nullable();
            $table->timestamp('feedback_released_at')->nullable();
            $table->timestamps();

            $table->unique(['assignment_id', 'student_record_id']);
            $table->unique('assignment_eligibility_id');
            $table->index(['assignment_id', 'status']);
        });

        Schema::create('assignment_submission_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_submission_id')->constrained(indexName: 'assignment_submission_attachments_assignment__ee865b1940')->cascadeOnDelete();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->string('original_name');
            $table->string('stored_path')->unique();
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size_bytes');
            $table->timestamps();
        });

        Schema::create('assignment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained()->restrictOnDelete();
            $table->foreignId('assignment_submission_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('student_record_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('actor_user_id')->constrained('users')->restrictOnDelete();
            $table->string('event_type', 60);
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['assignment_id', 'event_type']);
            $table->index(['assignment_submission_id', 'event_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignment_events');
        Schema::dropIfExists('assignment_submission_attachments');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignment_eligibilities');
        Schema::dropIfExists('assignment_materials');
        Schema::dropIfExists('assignments');
    }
};
