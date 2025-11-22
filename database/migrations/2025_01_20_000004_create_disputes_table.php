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
        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('payment_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            
            // Dispute details
            $table->enum('raised_by', ['hospital', 'doctor']);
            $table->enum('dispute_type', ['payment', 'attendance', 'quality', 'other'])->default('other');
            $table->string('title');
            $table->text('description');
            $table->json('evidence')->nullable(); // Array of file paths or URLs
            
            // Resolution
            $table->enum('status', ['open', 'under_review', 'resolved', 'closed', 'rejected'])->default('open');
            $table->foreignId('resolved_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->text('resolution_notes')->nullable();
            $table->timestamp('resolved_at')->nullable();
            
            // Outcome
            $table->enum('outcome', ['favor_hospital', 'favor_doctor', 'partial', 'dismissed'])->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->decimal('additional_payment', 10, 2)->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disputes');
    }
};

