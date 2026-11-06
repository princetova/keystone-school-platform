<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examination_drafts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_offering_id')->constrained()->restrictOnDelete();
            $table->string('examination_type', 40);
            $table->string('title', 180);
            $table->unsignedSmallInteger('duration_minutes');
            $table->unsignedSmallInteger('expected_objective_count')->default(0);
            $table->unsignedSmallInteger('expected_theory_count')->default(0);
            $table->decimal('expected_total_marks', 8, 2);
            $table->string('state', 32)->default('draft');
            $table->unsignedInteger('revision_number')->default(0);
            $table->timestamp('import_reviewed_at')->nullable();
            $table->timestamp('ready_for_review_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['teacher_record_id', 'state'], 'examination_drafts_teacher_state_index');
            $table->index(['academic_offering_id', 'state'], 'examination_drafts_offering_state_index');
        });

        Schema::create('examination_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_draft_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_question_id')->nullable()->constrained('examination_questions')->cascadeOnDelete();
            $table->string('question_type', 20);
            $table->unsignedSmallInteger('sequence');
            $table->string('number_label', 24);
            $table->text('prompt');
            $table->decimal('marks', 8, 2)->default(0);
            $table->string('correct_option_key', 8)->nullable();
            $table->string('source', 20)->default('manual');
            $table->text('import_warning')->nullable();
            $table->timestamps();

            $table->unique(['examination_draft_id', 'question_type', 'number_label'], 'examination_question_number_unique');
            $table->index(['examination_draft_id', 'parent_question_id', 'sequence'], 'examination_question_order_index');
        });

        Schema::create('examination_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_question_id')->constrained()->cascadeOnDelete();
            $table->string('option_key', 8);
            $table->unsignedTinyInteger('sequence');
            $table->text('content');
            $table->timestamps();

            $table->unique(['examination_question_id', 'option_key'], 'examination_option_key_unique');
            $table->unique(['examination_question_id', 'sequence'], 'examination_option_sequence_unique');
        });

        Schema::create('examination_draft_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_draft_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('revision_number');
            $table->string('reason', 120);
            $table->json('snapshot');
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at');

            $table->unique(['examination_draft_id', 'revision_number'], 'examination_revision_number_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_draft_revisions');
        Schema::dropIfExists('examination_question_options');
        Schema::dropIfExists('examination_questions');
        Schema::dropIfExists('examination_drafts');
    }
};
