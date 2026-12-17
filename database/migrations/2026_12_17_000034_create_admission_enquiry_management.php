<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('can_manage_admission_enquiries')->default(false);
        });
        Schema::create('admission_enquiries', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 32)->unique();
            $table->uuid('submission_uuid')->unique();
            $table->char('fingerprint', 64);
            $table->text('parent_name');
            $table->text('phone');
            $table->text('email');
            $table->string('intended_grade', 80);
            $table->string('boarding_preference', 20);
            $table->text('message');
            $table->string('status', 24)->default('new');
            $table->timestamps();
            $table->index(['status', 'created_at'], 'enquiries_status_created_idx');
        });
        Schema::create('admission_enquiry_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->constrained('admission_enquiries')->cascadeOnDelete();
            $table->string('channel', 16);
            $table->string('recipient', 254);
            $table->string('status', 24)->default('pending');
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->timestamp('available_at')->nullable();
            $table->timestamp('leased_until')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->string('provider_id')->nullable();
            $table->string('last_error', 120)->nullable();
            $table->timestamps();
            $table->unique(['enquiry_id', 'channel', 'recipient'], 'enquiry_notification_recipient_unique');
            $table->index(['status', 'available_at'], 'enquiry_notification_ready_idx');
        });
        Schema::create('admission_enquiry_activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enquiry_id')->nullable()->constrained('admission_enquiries')->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('event', 48);
            $table->string('from_status', 24)->nullable();
            $table->string('to_status', 24)->nullable();
            $table->text('note')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admission_enquiry_activities');
        Schema::dropIfExists('admission_enquiry_notifications');
        Schema::dropIfExists('admission_enquiries');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('can_manage_admission_enquiries'));
    }
};
