<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('examination_drafts', function (Blueprint $table): void {
            $table->string('response_mode', 16)->default('digital')->after('examination_type');
            $table->index(['response_mode', 'state'], 'examination_drafts_mode_state_index');
        });

        Schema::create('examination_paper_theory_assessments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('examination_attempt_id')->unique('examination_paper_theory_assessments_examinat_c7dc169041')->constrained(indexName: 'examination_paper_theory_assessments_examinat_8a1d4e8ff1')->cascadeOnDelete();
            $table->decimal('theory_maximum', 10, 2);
            $table->decimal('awarded_marks', 10, 2)->nullable();
            $table->string('status', 32)->default('awaiting_paper_script');
            $table->text('teacher_comments')->nullable();
            $table->foreignId('received_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('received_at')->nullable();
            $table->foreignId('teacher_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('draft_saved_at')->nullable();
            $table->foreignId('finalized_by_user_id')->nullable()->constrained('users', indexName: 'examination_paper_theory_assessments_finalize_b3ac0ee614')->nullOnDelete();
            $table->timestamp('finalized_at')->nullable();
            $table->text('exception_reason')->nullable();
            $table->timestamps();

            $table->index(['status', 'updated_at'], 'paper_theory_status_updated_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_paper_theory_assessments');
        Schema::table('examination_drafts', function (Blueprint $table): void {
            $table->dropIndex('examination_drafts_mode_state_index');
            $table->dropColumn('response_mode');
        });
    }
};
