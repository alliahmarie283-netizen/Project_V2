<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
use Illuminate\Support\Facades\DB;

$sql = file_get_contents('ph-address-api/ph_address_proxyapi.sql');

preg_match_all('/INSERT INTO `([^`]+)` \(([^)]+)\) VALUES\s*(.*?);/is', $sql, $matches, PREG_SET_ORDER);

DB::statement('PRAGMA synchronous = OFF');
DB::statement('PRAGMA journal_mode = MEMORY');

foreach ($matches as $match) {
    $table = $match[1];
    if (in_array($table, ['ph_region', 'ph_province'])) {
        // already inserted
    }
    $columns = $match[2];
    $valuesStr = trim($match[3]);
    
    // remove leading and trailing parentheses
    if (substr($valuesStr, 0, 1) === '(') $valuesStr = substr($valuesStr, 1);
    if (substr($valuesStr, -1) === ')') $valuesStr = substr($valuesStr, 0, -1);
    
    $rows = explode("),(", $valuesStr);
    
    echo "Inserting " . count($rows) . " rows into $table...\n";
    
    DB::beginTransaction();
    foreach (array_chunk($rows, 50) as $chunk) {
        $insertQuery = "INSERT INTO `$table` ($columns) VALUES ";
        $insertQuery .= "(" . implode("),(", $chunk) . ");";
        try {
            DB::insert($insertQuery);
        } catch (Exception $e) {
            echo "Error in chunk: " . $e->getMessage() . "\n";
            exit(1);
        }
    }
    DB::commit();
}
echo "Database seeding fixed!\n";
