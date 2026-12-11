<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examination_theory_marks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('examination_attempt_answer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('teacher_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('finalized_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedSmallInteger('question_index');
            $table->decimal('maximum_marks', 10, 2);
            $table->decimal('awarded_marks', 10, 2)->nullable();
            $table->string('status', 32)->default('unmarked');
            $table->text('comments')->nullable();
            $table->json('annotations')->nullable();
            $table->timestamp('draft_saved_at')->nullable();
            $table->timestamp('finalized_at')->nullable();
            $table->timestamps();

            $table->unique(['examination_attempt_id', 'question_index'], 'exam_theory_mark_attempt_question_unique');
            $table->index(['teacher_user_id', 'status'], 'exam_theory_mark_teacher_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_theory_marks');
    }
};
