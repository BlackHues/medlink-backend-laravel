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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('hospital_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['pending', 'in_escrow', 'released', 'refunded', 'failed'])->default('pending');
            $table->enum('payment_method', ['card', 'bank_transfer', 'wallet', 'other'])->nullable();
            $table->string('transaction_id')->nullable()->unique();
            $table->text('payment_details')->nullable(); // JSON for additional payment info
            $table->timestamp('escrow_date')->nullable();
            $table->timestamp('release_date')->nullable();
            $table->timestamp('refund_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};




