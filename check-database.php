<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== Database Connection Test ===\n\n";

try {
    $pdo = DB::connection()->getPdo();
    echo "✅ Database connection successful!\n";
    echo "Database: " . DB::connection()->getDatabaseName() . "\n\n";
    
    // Check if tables exist
    echo "=== Checking Tables ===\n";
    
    $tables = ['doctors', 'personal_access_tokens', 'migrations'];
    
    foreach ($tables as $table) {
        try {
            $exists = Schema::hasTable($table);
            if ($exists) {
                echo "✅ Table '$table' exists\n";
                
                // Count records
                $count = DB::table($table)->count();
                echo "   Records: $count\n";
            } else {
                echo "❌ Table '$table' does NOT exist\n";
            }
        } catch (\Exception $e) {
            echo "❌ Error checking table '$table': " . $e->getMessage() . "\n";
        }
    }
    
    // Check doctors table structure
    echo "\n=== Checking doctors table structure ===\n";
    if (Schema::hasTable('doctors')) {
        $columns = Schema::getColumnListing('doctors');
        $required = ['name', 'email', 'password', 'profile_photo', 'current_location', 
                     'professional_achievements', 'medical_council_reg_no', 'qualifications',
                     'specialization', 'experience', 'current_hospital', 'preferred_work_type',
                     'preferred_location', 'degree_certificate', 'id_proof', 
                     'medical_registration_certificate'];
        
        foreach ($required as $col) {
            if (in_array($col, $columns)) {
                echo "✅ Column '$col' exists\n";
            } else {
                echo "❌ Column '$col' is MISSING\n";
            }
        }
    }
    
} catch (\Exception $e) {
    echo "❌ Database connection failed!\n";
    echo "Error: " . $e->getMessage() . "\n";
    echo "\nPlease check your .env file:\n";
    echo "- DB_CONNECTION=mysql\n";
    echo "- DB_HOST=127.0.0.1\n";
    echo "- DB_PORT=3306\n";
    echo "- DB_DATABASE=doctor_db\n";
    echo "- DB_USERNAME=root\n";
    echo "- DB_PASSWORD=(your password if set)\n";
}

echo "\n=== Test Complete ===\n";



