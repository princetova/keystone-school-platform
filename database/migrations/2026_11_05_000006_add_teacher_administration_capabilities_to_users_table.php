<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('can_provision_teacher_accounts')->default(false);
            $table->boolean('can_manage_teaching_assignments')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'can_provision_teacher_accounts',
                'can_manage_teaching_assignments',
            ]);
        });
    }
};
