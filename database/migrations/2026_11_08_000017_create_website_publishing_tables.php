<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->boolean('can_manage_website_content')->default(false);
        });

        Schema::create('website_content_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('content_type', 40);
            $table->string('name', 80);
            $table->string('slug', 100);
            $table->timestamps();
            $table->unique(['content_type', 'slug']);
        });

        Schema::create('website_contents', function (Blueprint $table): void {
            $table->id();
            $table->string('content_type', 40)->index();
            $table->foreignId('category_id')->nullable()->constrained('website_content_categories')->nullOnDelete();
            $table->string('title', 180);
            $table->string('slug', 220)->unique();
            $table->string('excerpt', 500)->nullable();
            $table->longText('body');
            $table->string('status', 24)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamp('archived_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['content_type', 'status', 'published_at']);
        });

        Schema::create('website_content_media', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('website_content_id')->constrained()->cascadeOnDelete();
            $table->string('role', 24);
            $table->string('disk', 40)->default('local');
            $table->string('path', 500);
            $table->string('original_name', 255);
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size_bytes');
            $table->string('alt_text', 180);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['website_content_id', 'role', 'sort_order']);
        });

        Schema::create('website_content_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('website_content_id')->constrained()->cascadeOnDelete();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 60);
            $table->string('from_status', 24)->nullable();
            $table->string('to_status', 24)->nullable();
            $table->json('context')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['website_content_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_content_events');
        Schema::dropIfExists('website_content_media');
        Schema::dropIfExists('website_contents');
        Schema::dropIfExists('website_content_categories');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('can_manage_website_content');
        });
    }
};
