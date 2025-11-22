<?php
require 'bootstrap/app.php';

$app->make('Illuminate\Contracts\Http\Kernel');

use Illuminate\Support\Facades\DB;

// Get all columns from doctors table
$columns = DB::select('SHOW COLUMNS FROM doctors');

echo "=== DOCTORS TABLE COLUMNS ===\n";
foreach ($columns as $col) {
    echo $col->Field . " - " . $col->Type . " (" . ($col->Null === 'YES' ? 'nullable' : 'required') . ")\n";
}

// Check if specific columns exist
$fieldNames = array_map(fn($c) => $c->Field, $columns);
echo "\n=== FILE UPLOAD COLUMNS ===\n";
echo "profile_photo: " . (in_array('profile_photo', $fieldNames) ? '✓ EXISTS' : '✗ MISSING') . "\n";
echo "degree_certificate: " . (in_array('degree_certificate', $fieldNames) ? '✓ EXISTS' : '✗ MISSING') . "\n";
echo "id_proof: " . (in_array('id_proof', $fieldNames) ? '✓ EXISTS' : '✗ MISSING') . "\n";
echo "medical_registration_certificate: " . (in_array('medical_registration_certificate', $fieldNames) ? '✓ EXISTS' : '✗ MISSING') . "\n";

// Check hospitals table
$hospitalColumns = DB::select('SHOW COLUMNS FROM hospitals');
$hospitalFieldNames = array_map(fn($c) => $c->Field, $hospitalColumns);
echo "\n=== HOSPITALS TABLE COLUMNS ===\n";
echo "logo_path: " . (in_array('logo_path', $hospitalFieldNames) ? '✓ EXISTS' : '✗ MISSING') . "\n";
echo "license_document: " . (in_array('license_document', $hospitalFieldNames) ? '✓ EXISTS' : '✗ MISSING') . "\n";
