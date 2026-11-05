<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_session_id')->constrained()->restrictOnDelete();
            $table->foreignId('school_grade_id')->constrained()->restrictOnDelete();
            $table->string('status', 24)->default('enrolled');
            // A value of 1 marks the verified row; historical rows use null.
            $table->unsignedTinyInteger('current_marker')->nullable()->default(1);
            $table->date('effective_on')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->string('reason', 500)->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('superseded_by_enrollment_id')
                ->nullable()
                ->constrained('student_enrollments')
                ->nullOnDelete();
            $table->timestamps();

            $table->unique(
                ['student_record_id', 'academic_session_id', 'current_marker'],
                'student_enrollments_current_scope_unique',
            );
            $table->index(
                ['academic_session_id', 'school_grade_id', 'current_marker'],
                'student_enrollments_class_list_index',
            );
        });

        Schema::create('academic_enrollment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_session_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_enrollment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('from_school_grade_id')->nullable()->constrained('school_grades')->nullOnDelete();
            $table->foreignId('to_school_grade_id')->nullable()->constrained('school_grades')->nullOnDelete();
            $table->string('event_type', 40);
            $table->string('reason', 500)->nullable();
            $table->foreignId('performed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['student_record_id', 'academic_session_id'], 'academic_enrollment_events_history_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_enrollment_events');
        Schema::dropIfExists('student_enrollments');
    }
};
