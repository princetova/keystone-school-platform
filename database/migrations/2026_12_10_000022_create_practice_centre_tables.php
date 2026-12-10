<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('can_manage_practice_questions')->default(false)->index();
            $table->boolean('can_publish_practice_questions')->default(false)->index();
        });

        Schema::create('practice_questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('school_grade_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->string('topic', 160);
            $table->string('difficulty', 24);
            $table->string('question_type', 24)->default('objective');
            $table->string('collection_name', 160);
            $table->string('source_type', 40);
            $table->string('source_label', 180);
            $table->string('source_reference', 500)->nullable();
            $table->timestamp('rights_verified_at')->nullable();
            $table->foreignId('rights_verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 24)->default('draft');
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->index(['school_grade_id', 'subject_id', 'status'], 'practice_questions_scope_status_index');
            $table->index(['status', 'topic'], 'practice_questions_status_topic_index');
            $table->index(['status', 'collection_name'], 'practice_questions_status_collection_index');
        });

        Schema::create('practice_question_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('practice_question_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('version_number');
            $table->text('prompt');
            $table->longText('explanation')->nullable();
            $table->string('correct_option_key', 8);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['practice_question_id', 'version_number'], 'practice_question_version_unique');
            $table->index(['practice_question_id', 'version_number'], 'practice_question_version_order_index');
        });

        Schema::create('practice_question_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('practice_question_version_id')->constrained()->restrictOnDelete();
            $table->string('option_key', 8);
            $table->unsignedTinyInteger('sequence');
            $table->text('content');
            $table->timestamps();

            $table->unique(['practice_question_version_id', 'option_key'], 'practice_option_key_unique');
            $table->unique(['practice_question_version_id', 'sequence'], 'practice_option_sequence_unique');
        });

        Schema::create('practice_question_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('practice_question_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->string('from_status', 24)->nullable();
            $table->string('to_status', 24)->nullable();
            $table->unsignedInteger('version_number')->nullable();
            $table->text('reason')->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['practice_question_id', 'created_at'], 'practice_question_event_timeline_index');
        });

        Schema::create('practice_attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_grade_id')->constrained()->restrictOnDelete();
            $table->foreignId('subject_id')->constrained()->restrictOnDelete();
            $table->string('topic', 160)->nullable();
            $table->string('collection_name', 160)->nullable();
            $table->string('status', 24)->default('in_progress');
            $table->unsignedSmallInteger('question_count');
            $table->unsignedSmallInteger('answered_count')->default(0);
            $table->unsignedSmallInteger('correct_count')->default(0);
            $table->decimal('score_percent', 5, 2)->nullable();
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['student_record_id', 'status', 'started_at'], 'practice_attempt_student_status_index');
            $table->index(['subject_id', 'topic', 'status'], 'practice_attempt_subject_topic_index');
        });

        Schema::create('practice_attempt_questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('practice_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('practice_question_id')->constrained()->restrictOnDelete();
            $table->foreignId('practice_question_version_id')->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('sequence');
            $table->json('option_order');
            $table->string('selected_option_key', 8)->nullable();
            $table->boolean('is_correct')->nullable();
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();

            $table->unique(['practice_attempt_id', 'sequence'], 'practice_attempt_question_sequence_unique');
            $table->unique(['practice_attempt_id', 'practice_question_id'], 'practice_attempt_question_unique');
        });

        Schema::create('practice_attempt_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('practice_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 50);
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['practice_attempt_id', 'created_at'], 'practice_attempt_event_timeline_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_attempt_events');
        Schema::dropIfExists('practice_attempt_questions');
        Schema::dropIfExists('practice_attempts');
        Schema::dropIfExists('practice_question_events');
        Schema::dropIfExists('practice_question_options');
        Schema::dropIfExists('practice_question_versions');
        Schema::dropIfExists('practice_questions');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['can_manage_practice_questions']);
            $table->dropIndex(['can_publish_practice_questions']);
            $table->dropColumn(['can_manage_practice_questions', 'can_publish_practice_questions']);
        });
    }
};
