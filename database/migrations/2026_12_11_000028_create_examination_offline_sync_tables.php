<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('examination_answer_sync_operations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('examination_attempt_id')->constrained(indexName: 'examination_answer_sync_operations_examinatio_73757e1bb7')->cascadeOnDelete();
            $table->uuid('operation_id');
            $table->unsignedSmallInteger('question_index');
            $table->unsignedBigInteger('client_sequence');
            $table->char('payload_hash', 64);
            $table->string('state', 24)->default('received');
            $table->text('failure_reason')->nullable();
            $table->timestamp('server_saved_at')->nullable();
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();

            $table->unique(['examination_attempt_id', 'operation_id'], 'exam_sync_attempt_operation_unique');
            $table->index(['examination_attempt_id', 'state', 'created_at'], 'exam_sync_attempt_state_index');
        });

        Schema::create('examination_submission_intents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('examination_attempt_id')->unique()->constrained()->cascadeOnDelete();
            $table->uuid('intent_id')->unique();
            $table->string('state', 24)->default('pending');
            $table->text('failure_reason')->nullable();
            $table->uuid('receipt_code')->nullable();
            $table->timestamp('requested_at');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('examination_submission_intents');
        Schema::dropIfExists('examination_answer_sync_operations');
    }
};
