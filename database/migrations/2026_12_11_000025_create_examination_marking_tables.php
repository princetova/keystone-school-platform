<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examination_marking_runs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_attempt_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('examination_approved_version_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('pending');
            $table->decimal('objective_total', 10, 2)->nullable();
            $table->unsignedSmallInteger('objective_question_count')->default(0);
            $table->unsignedSmallInteger('marked_question_count')->default(0);
            $table->char('version_content_hash', 64);
            $table->unsignedSmallInteger('retry_count')->default(0);
            $table->string('error_code', 64)->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'completed_at'], 'exam_marking_status_index');
        });

        Schema::create('examination_objective_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_marking_run_id')->constrained()->cascadeOnDelete();
            $table->foreignId('examination_attempt_answer_id')->nullable()->constrained(indexName: 'examination_objective_marks_examination_attem_9d0d75f559')->nullOnDelete();
            $table->unsignedSmallInteger('question_index');
            $table->string('answer_option_key', 8)->nullable();
            $table->string('correct_option_key', 8);
            $table->decimal('awarded_marks', 10, 2);
            $table->decimal('maximum_marks', 10, 2);
            $table->string('outcome', 20);
            $table->timestamps();

            $table->unique(['examination_marking_run_id', 'question_index'], 'exam_objective_mark_question_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_objective_marks');
        Schema::dropIfExists('examination_marking_runs');
    }
};
