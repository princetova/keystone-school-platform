<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examination_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_schedule_id')->constrained()->restrictOnDelete();
            $table->foreignId('examination_approved_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->string('status', 20)->default('in_progress');
            $table->timestamp('started_at');
            $table->timestamp('deadline_at');
            $table->timestamp('last_activity_at');
            $table->timestamp('submitted_at')->nullable();
            $table->string('submission_reason', 20)->nullable();
            $table->uuid('receipt_code')->nullable()->unique();
            $table->timestamps();

            $table->unique(['examination_schedule_id', 'student_record_id'], 'exam_attempt_schedule_student_unique');
            $table->index(['status', 'deadline_at'], 'exam_attempt_deadline_index');
            $table->index(['student_record_id', 'status'], 'exam_attempt_student_status_index');
        });

        Schema::create('examination_attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_attempt_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('question_index');
            $table->string('question_type', 20);
            $table->string('objective_option_key', 8)->nullable();
            $table->longText('theory_text')->nullable();
            $table->json('handwriting_strokes')->nullable();
            $table->unsignedBigInteger('client_sequence')->default(0);
            $table->timestamp('server_saved_at');
            $table->timestamps();

            $table->unique(['examination_attempt_id', 'question_index'], 'exam_answer_attempt_question_unique');
        });

        Schema::create('examination_question_flags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_attempt_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('question_index');
            $table->boolean('marked_for_review')->default(false);
            $table->timestamp('updated_at');

            $table->unique(['examination_attempt_id', 'question_index'], 'exam_flag_attempt_question_unique');
        });

        Schema::create('examination_question_problem_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_attempt_id')->constrained(indexName: 'examination_question_problem_reports_examinat_513782a83f')->cascadeOnDelete();
            $table->unsignedSmallInteger('question_index');
            $table->string('category', 40);
            $table->text('explanation')->nullable();
            $table->timestamps();

            $table->unique(['examination_attempt_id', 'question_index'], 'exam_report_attempt_question_unique');
        });

        Schema::create('examination_attempt_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_attempt_id')->constrained()->cascadeOnDelete();
            $table->string('event_type', 32);
            $table->unsignedSmallInteger('question_index')->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['examination_attempt_id', 'created_at'], 'exam_attempt_event_timeline_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_attempt_events');
        Schema::dropIfExists('examination_question_problem_reports');
        Schema::dropIfExists('examination_question_flags');
        Schema::dropIfExists('examination_attempt_answers');
        Schema::dropIfExists('examination_attempts');
    }
};
