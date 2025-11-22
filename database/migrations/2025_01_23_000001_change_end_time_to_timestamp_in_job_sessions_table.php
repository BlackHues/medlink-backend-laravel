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
        Schema::table('job_sessions', function (Blueprint $table) {
            // Change end_time from time to timestamp to store full datetime
            $table->timestamp('end_time')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_sessions', function (Blueprint $table) {
            // Revert back to time type
            $table->time('end_time')->nullable()->change();
        });
    }
};

