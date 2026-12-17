<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL DDL can leave these columns in place after a later index failure.
        foreach (['part_index', 'part_count'] as $column) {
            if (! Schema::hasColumn('admission_enquiry_notifications', $column)) {
                Schema::table('admission_enquiry_notifications', function (Blueprint $table) use ($column) {
                    $table->unsignedSmallInteger($column)->default(1);
                });
            }
        }
        // Create the replacement first: MySQL needs an enquiry_id-leading index
        // throughout the change to support the existing foreign key.
        if (! Schema::hasIndex('admission_enquiry_notifications', 'enquiry_recipient_part_unique')) {
            Schema::table('admission_enquiry_notifications', function (Blueprint $table) {
                $table->unique(['enquiry_id', 'channel', 'recipient', 'part_index'], 'enquiry_recipient_part_unique');
            });
        }
        if (Schema::hasIndex('admission_enquiry_notifications', 'enquiry_notification_recipient_unique')) {
            Schema::table('admission_enquiry_notifications', function (Blueprint $table) {
                $table->dropUnique('enquiry_notification_recipient_unique');
            });
        }
    }

    public function down(): void
    {
        if (DB::table('admission_enquiry_notifications')->where('part_index', '>', 1)->exists()) {
            throw new RuntimeException('Preserve enquiry notification parts; use the documented code rollback.');
        }
        Schema::table('admission_enquiry_notifications', function (Blueprint $table) {
            $table->unique(['enquiry_id', 'channel', 'recipient'], 'enquiry_notification_recipient_unique');
        });
        Schema::table('admission_enquiry_notifications', function (Blueprint $table) {
            $table->dropUnique('enquiry_recipient_part_unique');
            $table->dropColumn(['part_index', 'part_count']);
        });
    }
};
