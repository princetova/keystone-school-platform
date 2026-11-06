<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examination_eligibility_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examination_schedule_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_record_id')->constrained()->restrictOnDelete();
            $table->foreignId('student_enrollment_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 16);
            $table->string('reason', 120);
            $table->timestamp('created_at');
            $table->index(['examination_schedule_id', 'student_record_id', 'created_at'], 'exam_eligibility_audit_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_eligibility_events');
    }
};
