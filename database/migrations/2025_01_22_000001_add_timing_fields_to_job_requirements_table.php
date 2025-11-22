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
        // Add timing fields. Guard against missing `work_required_date` column
        // to avoid failures when migrations run out-of-order or when the column
        // wasn't previously created.
        if (Schema::hasTable('job_requirements')) {
            $hasWorkDate = Schema::hasColumn('job_requirements', 'work_required_date');

            Schema::table('job_requirements', function (Blueprint $table) use ($hasWorkDate) {
                if ($hasWorkDate) {
                    $table->time('start_time')->nullable()->after('work_required_date');
                } else {
                    $table->time('start_time')->nullable();
                }

                $table->time('end_time')->nullable()->after('start_time');
                $table->integer('duration_hours')->nullable()->after('end_time')->comment('Duration in hours (e.g., 1, 2, 3)');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_requirements', function (Blueprint $table) {
            $table->dropColumn(['start_time', 'end_time', 'duration_hours']);
        });
    }
};

