<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teaching_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_offering_id')->constrained()->restrictOnDelete();
            $table->string('status', 24)->default('assigned');
            $table->unsignedTinyInteger('current_marker')->nullable()->default(1);
            $table->timestamp('assigned_at');
            $table->timestamp('revoked_at')->nullable();
            $table->string('reason', 500)->nullable();
            $table->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('superseded_by_assignment_id')
                ->nullable()
                ->constrained('teaching_assignments')
                ->nullOnDelete();
            $table->timestamps();

            $table->unique(
                ['teacher_record_id', 'academic_offering_id', 'current_marker'],
                'teaching_assignments_current_scope_unique',
            );
            $table->index(
                ['academic_offering_id', 'current_marker'],
                'teaching_assignments_offering_index',
            );
        });

        Schema::create('teaching_assignment_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('teaching_assignment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('from_academic_offering_id')->nullable()->constrained('academic_offerings')->nullOnDelete();
            $table->foreignId('to_academic_offering_id')->nullable()->constrained('academic_offerings')->nullOnDelete();
            $table->string('event_type', 40);
            $table->string('reason', 500)->nullable();
            $table->foreignId('performed_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['teacher_record_id', 'created_at'], 'teaching_assignment_events_history_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teaching_assignment_events');
        Schema::dropIfExists('teaching_assignments');
    }
};
