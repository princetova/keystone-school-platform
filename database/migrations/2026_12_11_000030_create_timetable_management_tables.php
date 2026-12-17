<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('can_manage_timetables')->default(false);
            $table->boolean('can_review_timetables')->default(false);
            $table->boolean('can_publish_timetables')->default(false);
        });

        Schema::create('school_terms', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_session_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('code', 32);
            $table->date('starts_on');
            $table->date('ends_on');
            $table->unsignedTinyInteger('sequence');
            $table->boolean('is_current')->default(false);
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['academic_session_id', 'code']);
        });

        Schema::create('timetable_blocks', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_term_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week');
            $table->string('label', 80);
            $table->time('starts_at');
            $table->time('ends_at');
            $table->string('block_type', 24)->default('teaching');
            $table->unsignedSmallInteger('sequence');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['school_term_id', 'day_of_week', 'starts_at']);
        });

        Schema::create('timetables', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_session_id')->constrained()->restrictOnDelete();
            $table->foreignId('school_term_id')->constrained()->restrictOnDelete();
            $table->foreignId('school_grade_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('version_number')->default(1);
            $table->string('state', 32)->default('draft');
            $table->text('review_feedback')->nullable();
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('submitted_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('reviewed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('published_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();
            $table->unique(['academic_session_id', 'school_term_id', 'school_grade_id', 'version_number'], 'timetables_version_unique');
            $table->index(['school_term_id', 'school_grade_id', 'state']);
        });

        Schema::create('timetable_entries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('timetable_id')->constrained()->cascadeOnDelete();
            $table->foreignId('timetable_block_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_offering_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('teaching_assignment_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('title', 160)->nullable();
            $table->timestamps();
            $table->index(['timetable_block_id', 'teaching_assignment_id'], 'timetable_entries_timetable_block_id_teaching_fa4b4f0b09');
        });

        Schema::create('timetable_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('timetable_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->string('from_state', 32)->nullable();
            $table->string('to_state', 32)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');
            $table->index(['timetable_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('timetable_events');
        Schema::dropIfExists('timetable_entries');
        Schema::dropIfExists('timetables');
        Schema::dropIfExists('timetable_blocks');
        Schema::dropIfExists('school_terms');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['can_manage_timetables', 'can_review_timetables', 'can_publish_timetables']);
        });
    }
};
