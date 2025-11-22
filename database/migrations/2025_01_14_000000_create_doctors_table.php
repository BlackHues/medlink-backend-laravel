<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();

            // Basic Details
            $table->string('name');
            $table->string('phone_number')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('profile_photo')->nullable();

            // Professional Details
            $table->text('professional_achievements')->nullable();
            $table->string('medical_council_reg_no')->nullable();
            $table->string('qualifications')->nullable();
            $table->string('specialization')->nullable();
            $table->string('experience')->nullable();
            $table->string('current_hospital')->nullable();
            $table->string('current_location')->nullable();
            $table->string('preferred_work_type')->nullable();
            $table->string('preferred_location')->nullable();

            // Document Uploads (store file paths)
            $table->string('degree_certificate')->nullable();
            $table->string('id_proof')->nullable();
            $table->string('medical_registration_certificate')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
