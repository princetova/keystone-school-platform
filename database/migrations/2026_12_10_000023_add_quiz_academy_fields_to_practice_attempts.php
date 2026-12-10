<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('practice_attempts', function (Blueprint $table): void {
            $table->string('mode', 24)->default('practice')->after('student_record_id');
            $table->unsignedInteger('duration_seconds')->nullable()->after('question_count');
            $table->timestamp('deadline_at')->nullable()->after('started_at');
            $table->timestamp('expired_at')->nullable()->after('submitted_at');
            $table->index(['student_record_id', 'mode', 'status', 'started_at'], 'practice_attempt_quiz_history_index');
        });

        Schema::table('practice_attempt_questions', function (Blueprint $table): void {
            $table->boolean('marked_for_review')->default(false)->after('selected_option_key');
            $table->index(['practice_attempt_id', 'marked_for_review'], 'practice_attempt_review_index');
        });
    }

    public function down(): void
    {
        Schema::table('practice_attempt_questions', function (Blueprint $table): void {
            $table->dropIndex('practice_attempt_review_index');
            $table->dropColumn('marked_for_review');
        });

        Schema::table('practice_attempts', function (Blueprint $table): void {
            $table->dropIndex('practice_attempt_quiz_history_index');
            $table->dropColumn(['mode', 'duration_seconds', 'deadline_at', 'expired_at']);
        });
    }
};
