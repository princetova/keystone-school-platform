<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_registration_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('admission_section', 16);
            $table->unsignedSmallInteger('admission_year');
            $table->unsignedSmallInteger('last_sequence')->default(0);
            $table->timestamps();

            $table->unique(['admission_section', 'admission_year'], 'student_registration_sequences_scope_unique');
        });

        Schema::table('student_records', function (Blueprint $table) {
            // Nullable only so already-existing Phase 03A records remain intact for deliberate remediation.
            $table->string('first_name', 60)->nullable()->after('student_reference');
            $table->string('last_name', 60)->nullable()->after('first_name');
            $table->string('registration_number', 16)->nullable()->after('last_name');
            $table->string('admission_section', 16)->nullable()->after('registration_number');
            $table->unsignedSmallInteger('admission_year')->nullable()->after('admission_section');
            $table->unsignedSmallInteger('registration_sequence')->nullable()->after('admission_year');
            $table->string('parent_registered_phone', 11)->nullable()->after('registration_sequence');

            $table->unique('registration_number', 'student_records_registration_number_unique');
            $table->unique(
                ['admission_section', 'admission_year', 'registration_sequence'],
                'student_records_registration_sequence_unique',
            );
        });
    }

    public function down(): void
    {
        Schema::table('student_records', function (Blueprint $table) {
            $table->dropUnique('student_records_registration_number_unique');
            $table->dropUnique('student_records_registration_sequence_unique');
            $table->dropColumn([
                'first_name',
                'last_name',
                'registration_number',
                'admission_section',
                'admission_year',
                'registration_sequence',
                'parent_registered_phone',
            ]);
        });

        Schema::dropIfExists('student_registration_sequences');
    }
};
