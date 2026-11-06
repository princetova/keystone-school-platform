<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examination_import_jobs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('examination_draft_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('original_filename', 255);
            $table->string('stored_path', 500);
            $table->char('sha256', 64);
            $table->unsignedBigInteger('file_size');
            $table->string('status', 32)->default('processing');
            $table->json('parsed_payload')->nullable();
            $table->json('warnings')->nullable();
            $table->json('errors')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();

            $table->index(['examination_draft_id', 'created_at'], 'examination_import_job_history');
        });

        Schema::create('examination_import_assets', function (Blueprint $table) {
            $table->id();
            $table->uuid('examination_import_job_id');
            $table->foreign('examination_import_job_id')->references('id')->on('examination_import_jobs')->cascadeOnDelete();
            $table->string('original_name', 255);
            $table->string('stored_path', 500);
            $table->string('media_type', 120);
            $table->unsignedBigInteger('file_size');
            $table->string('review_status', 32)->default('needs_review');
            $table->string('warning', 500)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_import_assets');
        Schema::dropIfExists('examination_import_jobs');
    }
};
