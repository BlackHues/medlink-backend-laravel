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
        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            
            // Check-in details
            $table->enum('check_in_method', ['gps', 'qr_code', 'manual'])->default('gps');
            $table->timestamp('check_in_time')->nullable();
            $table->decimal('check_in_latitude', 10, 8)->nullable();
            $table->decimal('check_in_longitude', 11, 8)->nullable();
            $table->string('check_in_qr_code')->nullable();
            $table->text('check_in_notes')->nullable();
            
            // Check-out details
            $table->enum('check_out_method', ['gps', 'qr_code', 'manual'])->nullable();
            $table->timestamp('check_out_time')->nullable();
            $table->decimal('check_out_latitude', 10, 8)->nullable();
            $table->decimal('check_out_longitude', 11, 8)->nullable();
            $table->string('check_out_qr_code')->nullable();
            $table->text('check_out_notes')->nullable();
            
            // Status
            $table->enum('status', ['checked_in', 'checked_out', 'absent', 'late'])->default('checked_in');
            $table->boolean('hospital_verified')->default(false);
            $table->text('verification_notes')->nullable();
            
            $table->timestamps();
            
            // Ensure one attendance record per session
            $table->unique('job_session_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance');
    }
};

