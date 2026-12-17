<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('can_approve_examinations')->default(false);
        });

        Schema::create('examination_review_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_draft_id')->constrained()->restrictOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 32);
            $table->string('from_state', 32);
            $table->string('to_state', 32);
            $table->unsignedInteger('draft_revision_number');
            $table->text('reason')->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');
            $table->index(['examination_draft_id', 'created_at'], 'exam_review_event_timeline_index');
        });

        Schema::create('examination_approved_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_draft_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('version_number');
            $table->unsignedInteger('draft_revision_number');
            $table->json('snapshot');
            $table->char('content_hash', 64);
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at');
            $table->unique(['examination_draft_id', 'version_number'], 'exam_approved_version_unique');
            $table->unique(['examination_draft_id', 'draft_revision_number'], 'exam_approved_revision_unique');
        });

        Schema::create('examination_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_approved_version_id')->unique()->constrained()->restrictOnDelete();
            $table->foreignId('academic_offering_id')->constrained()->restrictOnDelete();
            $table->timestamp('opens_at');
            $table->timestamp('closes_at');
            $table->unsignedSmallInteger('duration_minutes');
            $table->text('instructions')->nullable();
            $table->string('state', 20)->default('scheduled');
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['academic_offering_id', 'opens_at', 'closes_at'], 'exam_schedule_conflict_index');
        });

        Schema::create('examination_schedule_eligibilities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_schedule_id')->constrained(indexName: 'examination_schedule_eligibilities_examinatio_3846367dcd')->cascadeOnDelete();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_enrollment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 16);
            $table->string('reason', 120);
            $table->timestamp('evaluated_at');
            $table->unique(['examination_schedule_id', 'student_record_id'], 'exam_schedule_student_unique');
            $table->index(['student_record_id', 'status'], 'exam_eligibility_student_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_schedule_eligibilities');
        Schema::dropIfExists('examination_schedules');
        Schema::dropIfExists('examination_approved_versions');
        Schema::dropIfExists('examination_review_events');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('can_approve_examinations'));
    }
};
