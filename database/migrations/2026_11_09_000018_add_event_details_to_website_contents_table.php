<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('website_contents', function (Blueprint $table): void {
            $table->timestamp('event_starts_at')->nullable()->index();
            $table->timestamp('event_ends_at')->nullable();
            $table->string('event_location', 160)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('website_contents', function (Blueprint $table): void {
            $table->dropIndex(['event_starts_at']);
            $table->dropColumn(['event_starts_at', 'event_ends_at', 'event_location']);
        });
    }
};
