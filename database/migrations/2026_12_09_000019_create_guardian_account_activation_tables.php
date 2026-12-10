<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('can_provision_guardian_accounts')->default(false);
        });

        Schema::table('guardian_records', function (Blueprint $table) {
            $table->string('email', 254)->nullable()->unique();
            $table->timestamp('activated_at')->nullable();
        });

        Schema::create('guardian_activation_credentials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_record_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->foreignId('issued_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['guardian_record_id', 'expires_at'], 'guardian_activation_expiry_index');
        });

        Schema::create('guardian_security_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('guardian_record_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event_type', 80);
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 1024)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');

            $table->index(['guardian_record_id', 'created_at'], 'guardian_security_events_history_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guardian_security_events');
        Schema::dropIfExists('guardian_activation_credentials');

        Schema::table('guardian_records', function (Blueprint $table) {
            $table->dropUnique('guardian_records_email_unique');
            $table->dropColumn(['email', 'activated_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('can_provision_guardian_accounts');
        });
    }
};
