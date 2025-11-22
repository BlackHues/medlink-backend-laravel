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
            $table->timestamp('approved_at')->nullable()->after('status');
            $table->timestamp('check_in_time')->nullable()->after('approved_at');
            $table->decimal('check_in_latitude', 10, 8)->nullable()->after('check_in_time');
            $table->decimal('check_in_longitude', 11, 8)->nullable()->after('check_in_latitude');
            $table->boolean('check_in_verified')->default(false)->after('check_in_longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_sessions', function (Blueprint $table) {
            $table->dropColumn([
                'approved_at',
                'check_in_time',
                'check_in_latitude',
                'check_in_longitude',
                'check_in_verified'
            ]);
        });
    }
};
















