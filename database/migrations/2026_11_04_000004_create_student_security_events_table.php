<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_security_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 64);
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 1024)->nullable();
            $table->json('context')->nullable();
            $table->timestamps();

            $table->index(['student_record_id', 'event_type', 'created_at'], 'student_security_events_student_record_id_eve_f27758b34f');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_security_events');
    }
};
