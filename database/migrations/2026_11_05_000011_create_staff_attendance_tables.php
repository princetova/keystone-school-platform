<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_challenges', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('attendance_workday_id')->constrained()->cascadeOnDelete();
            $table->char('nonce_hash', 64)->unique();
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->string('request_ip', 45)->nullable();
            $table->timestamp('created_at');
        });

        Schema::create('staff_attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_workday_id')->constrained()->restrictOnDelete();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('attendance_reporting_point_id')->constrained()->restrictOnDelete();
            $table->foreignId('attendance_verifier_id')->constrained()->restrictOnDelete();
            $table->date('attendance_date');
            $table->timestamp('checked_in_at');
            $table->timestamp('effective_check_in_at')->nullable();
            $table->string('status', 24)->default('present');
            $table->string('late_status', 24)->default('not_configured');
            $table->string('effective_late_status', 24)->nullable();
            $table->string('verification_method', 32);
            $table->char('evidence_hash', 64);
            $table->timestamps();
            $table->unique(['attendance_workday_id', 'teacher_record_id'], 'staff_attendance_once_per_workday');
            $table->index(['attendance_date', 'late_status']);
        });

        Schema::create('staff_attendance_exceptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->date('date_from');
            $table->date('date_to');
            $table->string('type', 32);
            $table->string('reason', 500);
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->index(['teacher_record_id', 'date_from', 'date_to'], 'attendance_exception_lookup');
        });

        Schema::create('staff_attendance_corrections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_attendance_record_id')->constrained()->restrictOnDelete();
            $table->timestamp('previous_effective_check_in_at')->nullable();
            $table->timestamp('new_effective_check_in_at');
            $table->string('previous_effective_late_status', 24)->nullable();
            $table->string('new_effective_late_status', 24);
            $table->string('reason', 500);
            $table->foreignId('corrected_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at');
        });

        Schema::create('staff_attendance_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_attendance_record_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('attendance_workday_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 48);
            $table->json('context')->nullable();
            $table->timestamp('created_at');
            $table->index(['teacher_record_id', 'created_at'], 'staff_attendance_event_history');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_attendance_events');
        Schema::dropIfExists('staff_attendance_corrections');
        Schema::dropIfExists('staff_attendance_exceptions');
        Schema::dropIfExists('staff_attendance_records');
        Schema::dropIfExists('attendance_challenges');
    }
};
