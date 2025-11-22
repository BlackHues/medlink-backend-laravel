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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->enum('user_type', ['doctor', 'hospital', 'admin'])->default('doctor');
            $table->unsignedBigInteger('user_id'); // Can be doctor_id, hospital_id, or admin_id
            $table->string('type'); // 'job_approved', 'message', 'system', etc.
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // Additional data (e.g., job_application_id, etc.)
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->enum('sender_type', ['doctor', 'hospital', 'admin'])->nullable();
            $table->unsignedBigInteger('sender_id')->nullable(); // Who sent the notification
            $table->timestamps();

            // Indexes for performance
            $table->index(['user_type', 'user_id', 'is_read']);
            $table->index(['user_type', 'user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};

