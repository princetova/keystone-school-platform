<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admission_enquiry_notifications', function (Blueprint $table) {
            $table->unsignedSmallInteger('part_index')->default(1);
            $table->unsignedSmallInteger('part_count')->default(1);
            $table->dropUnique('enquiry_notification_recipient_unique');
            $table->unique(['enquiry_id', 'channel', 'recipient', 'part_index'], 'enquiry_recipient_part_unique');
        });
    }

    public function down(): void
    {
        if (DB::table('admission_enquiry_notifications')->where('part_index', '>', 1)->exists()) {
            throw new RuntimeException('Preserve enquiry notification parts; use the documented code rollback.');
        }
        Schema::table('admission_enquiry_notifications', function (Blueprint $table) {
            $table->dropUnique('enquiry_recipient_part_unique');
            $table->unique(['enquiry_id', 'channel', 'recipient'], 'enquiry_notification_recipient_unique');
            $table->dropColumn(['part_index', 'part_count']);
        });
    }
};
