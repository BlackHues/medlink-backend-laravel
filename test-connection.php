<?php

// Simple database connection test
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Testing Database Connection ===\n\n";

try {
    // Test basic connection
    DB::connection()->getPdo();
    echo "✅ Database connection successful!\n";
    echo "Database: " . DB::connection()->getDatabaseName() . "\n\n";
    
    // Test if doctors table exists
    if (Schema::hasTable('doctors')) {
        echo "✅ Doctors table exists\n";
        $count = DB::table('doctors')->count();
        echo "   Total doctors: $count\n\n";
    } else {
        echo "❌ Doctors table does NOT exist\n";
        echo "   Run: php artisan migrate\n\n";
    }
    
    // Test if personal_access_tokens table exists
    if (Schema::hasTable('personal_access_tokens')) {
        echo "✅ Personal access tokens table exists\n";
        $count = DB::table('personal_access_tokens')->count();
        echo "   Total tokens: $count\n\n";
    } else {
        echo "❌ Personal access tokens table does NOT exist\n";
        echo "   Run: php artisan migrate\n\n";
    }
    
    echo "=== Connection Test Complete ===\n";
    
} catch (\PDOException $e) {
    echo "❌ Database connection FAILED!\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    echo "Possible issues:\n";
    echo "1. MySQL service is not running\n";
    echo "2. Wrong database credentials in .env file\n";
    echo "3. Database 'doctor_db' doesn't exist\n";
    echo "4. Wrong username/password\n\n";
    echo "Check your .env file and MySQL service status.\n";
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}



