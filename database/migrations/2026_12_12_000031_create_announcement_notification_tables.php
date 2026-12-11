<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('can_manage_announcements')->default(false);
            $table->boolean('can_review_announcements')->default(false);
            $table->boolean('can_publish_announcements')->default(false);
            $table->boolean('can_author_class_announcements')->default(false);
        });

        Schema::create('announcements', function (Blueprint $table): void {
            $table->id();
            $table->string('title', 180);
            $table->text('body');
            $table->string('category', 80)->default('General School Information');
            $table->string('priority', 16)->default('normal');
            $table->string('audience_type', 24);
            $table->unsignedBigInteger('audience_id')->nullable();
            $table->foreignId('academic_session_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('school_term_id')->nullable()->constrained()->nullOnDelete();
            $table->string('related_route', 80)->nullable();
            $table->string('state', 24)->default('draft');
            $table->text('review_feedback')->nullable();
            $table->timestamp('publish_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->foreignId('author_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('reviewer_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('publisher_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('updated_by_user_id')->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['state', 'publish_at', 'expires_at']);
            $table->index(['audience_type', 'audience_id']);
        });

        Schema::create('announcement_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('announcement_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->foreignId('created_by_user_id')->constrained('users')->restrictOnDelete();
            $table->json('snapshot');
            $table->timestamp('created_at');
            $table->unique(['announcement_id', 'version_number']);
        });

        Schema::create('announcement_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('announcement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->string('from_state', 24)->nullable();
            $table->string('to_state', 24)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at');
            $table->index(['announcement_id', 'created_at']);
        });

        Schema::create('announcement_reads', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('announcement_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('read_at');
            $table->unique(['announcement_id', 'user_id']);
            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_reads');
        Schema::dropIfExists('announcement_events');
        Schema::dropIfExists('announcement_versions');
        Schema::dropIfExists('announcements');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['can_manage_announcements', 'can_review_announcements', 'can_publish_announcements', 'can_author_class_announcements']);
        });
    }
};
