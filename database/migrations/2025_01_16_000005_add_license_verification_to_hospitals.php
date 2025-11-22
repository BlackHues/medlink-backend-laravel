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
        Schema::table('hospitals', function (Blueprint $table) {
            $table->string('license_number')->nullable()->after('name');
            $table->enum('license_status', ['pending', 'verified', 'rejected'])->default('pending')->after('license_number');
            $table->timestamp('license_verified_at')->nullable()->after('license_status');
            $table->string('license_document')->nullable()->after('license_verified_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('hospitals', function (Blueprint $table) {
            $table->dropColumn(['license_number', 'license_status', 'license_verified_at', 'license_document']);
        });
    }
};




