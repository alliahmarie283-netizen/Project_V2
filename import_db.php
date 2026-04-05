<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

// Read the SQL file
$sql = file_get_contents('ph-address-api/ph_address_proxyapi.sql');

// Split the SQL into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

$importedTables = 0;
$insertedRows = 0;

foreach ($statements as $statement) {
    if (empty($statement)) continue;

    // Skip MySQL-specific commands
    if (preg_match('/^(SET|START TRANSACTION|COMMIT|LOCK|UNLOCK)/i', $statement)) {
        continue;
    }

    // Skip comments
    if (preg_match('/^--/', $statement)) {
        continue;
    }

    // Handle CREATE TABLE statements - convert MySQL syntax to SQLite
    if (preg_match('/CREATE TABLE/i', $statement)) {
        // Convert MySQL ENGINE and other MySQL-specific syntax
        $statement = preg_replace('/ENGINE=\w+/i', '', $statement);
        $statement = preg_replace('/DEFAULT CHARSET=\w+/i', '', $statement);
        $statement = preg_replace('/COLLATE=\w+/i', '', $statement);
        $statement = preg_replace('/COMMENT\s*=\s*[\'"][^\'"]*[\'"]/i', '', $statement);
        $statement = preg_replace('/AUTO_INCREMENT/i', 'AUTOINCREMENT', $statement);
        $statement = preg_replace('/INT\(\d+\)/i', 'INTEGER', $statement);
        $statement = preg_replace('/TINYINT\(\d+\)/i', 'INTEGER', $statement);
        $statement = preg_replace('/BIGINT\(\d+\)/i', 'INTEGER', $statement);
        $statement = preg_replace('/UNSIGNED/i', '', $statement);
    }

    // Handle INSERT statements
    if (preg_match('/INSERT INTO/i', $statement)) {
        try {
            DB::insert($statement);
            $insertedRows++;
        } catch (Exception $e) {
            echo "Error inserting: " . $e->getMessage() . "\n";
            echo "Statement: " . substr($statement, 0, 100) . "...\n";
        }
        continue;
    }

    // Execute other statements
    try {
        DB::statement($statement);
        if (preg_match('/CREATE TABLE/i', $statement)) {
            $importedTables++;
        }
    } catch (Exception $e) {
        echo "Error executing: " . $e->getMessage() . "\n";
        echo "Statement: " . substr($statement, 0, 100) . "...\n";
    }
}

echo "Import completed!\n";
echo "Tables created: $importedTables\n";
echo "Insert operations: $insertedRows\n";
echo "Checking final counts...\n";

$citymunCount = DB::table('ph_citymun')->count();
$brgyCount = DB::table('ph_brgy')->count();
$regionCount = DB::table('ph_region')->count();
$provinceCount = DB::table('ph_province')->count();

echo "Regions: $regionCount\n";
echo "Provinces: $provinceCount\n";
echo "City/Municipalities: $citymunCount\n";
echo "Barangays: $brgyCount\n";
