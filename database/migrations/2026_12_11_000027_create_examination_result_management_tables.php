<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('can_review_examination_results')->default(false);
            $table->boolean('can_approve_examination_results')->default(false);
            $table->boolean('can_publish_examination_results')->default(false);
        });

        Schema::create('examination_result_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('examination_attempt_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('examination_schedule_id')->constrained()->restrictOnDelete();
            $table->foreignId('examination_approved_version_id')->constrained(indexName: 'examination_result_versions_examination_appro_615f8c9069')->restrictOnDelete();
            $table->unsignedSmallInteger('version_number');
            $table->string('status', 32);
            $table->decimal('objective_obtained', 10, 2);
            $table->decimal('objective_maximum', 10, 2);
            $table->decimal('theory_obtained', 10, 2);
            $table->decimal('theory_maximum', 10, 2);
            $table->decimal('total_obtained', 10, 2);
            $table->decimal('total_maximum', 10, 2);
            $table->decimal('percentage', 7, 2);
            $table->json('snapshot');
            $table->char('snapshot_hash', 64);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->text('decision_reason')->nullable();
            $table->timestamps();

            $table->unique(['examination_attempt_id', 'version_number'], 'exam_result_attempt_version_unique');
            $table->index(['status', 'created_at'], 'exam_result_status_created_index');
            $table->index(['student_record_id', 'status', 'published_at'], 'exam_result_student_release_index');
        });

        Schema::create('examination_result_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('examination_result_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 48);
            $table->string('from_status', 32)->nullable();
            $table->string('to_status', 32)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['examination_result_version_id', 'created_at'], 'exam_result_events_version_created_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_result_events');
        Schema::dropIfExists('examination_result_versions');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'can_review_examination_results',
                'can_approve_examination_results',
                'can_publish_examination_results',
            ]);
        });
    }
};
