<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guardian_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->string('first_name', 60);
            $table->string('last_name', 60);
            $table->string('registered_phone', 11);
            $table->timestamp('verified_at');
            $table->foreignId('verified_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('guardian_student_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_record_id')->constrained()->cascadeOnDelete();
            $table->timestamp('authorized_at');
            $table->foreignId('authorized_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();

            $table->unique(['guardian_record_id', 'student_record_id'], 'guardian_student_links_guardian_record_id_stu_99c07b5bd3');
            $table->index(['student_record_id', 'revoked_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guardian_student_links');
        Schema::dropIfExists('guardian_records');
    }
};
