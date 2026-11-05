<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admissions_interests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('admissions_applicant_profile_id')
                ->unique()
                ->constrained('admissions_applicant_profiles')
                ->cascadeOnDelete();
            $table->string('programme_interest', 120)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('draft');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions_interests');
    }
};
