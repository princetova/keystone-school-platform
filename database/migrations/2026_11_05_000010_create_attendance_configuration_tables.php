<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_reporting_points', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('instructions', 500)->nullable();
            $table->string('timezone', 64)->default('Africa/Lagos');
            $table->string('status', 16)->default('draft');
            $table->string('verification_method', 32)->default('signed_network');
            $table->string('verifier_url', 500)->nullable();
            $table->timestamp('coverage_tested_at')->nullable();
            $table->text('coverage_notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('attendance_verifiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_reporting_point_id')->constrained()->restrictOnDelete();
            $table->string('name', 120);
            $table->string('method', 32)->default('signed_network');
            $table->string('public_key', 64);
            $table->char('fingerprint', 64)->unique();
            $table->string('status', 16)->default('disabled');
            $table->timestamp('last_rotated_at')->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('attendance_workdays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_reporting_point_id')->constrained()->restrictOnDelete();
            $table->date('work_date');
            $table->time('opens_at');
            $table->time('late_after')->nullable();
            $table->time('attendance_cutoff');
            $table->time('closes_at');
            $table->string('status', 16)->default('scheduled');
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['attendance_reporting_point_id', 'work_date'], 'attendance_point_workdate_unique');
            $table->index(['work_date', 'status']);
        });

        Schema::create('attendance_workday_teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attendance_workday_id')->constrained()->cascadeOnDelete();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->timestamps();
            $table->unique(['attendance_workday_id', 'teacher_record_id'], 'attendance_workday_teacher_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_workday_teachers');
        Schema::dropIfExists('attendance_workdays');
        Schema::dropIfExists('attendance_verifiers');
        Schema::dropIfExists('attendance_reporting_points');
    }
};
