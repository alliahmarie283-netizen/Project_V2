<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
$citymunCols = Illuminate\Support\Facades\Schema::getColumnListing('ph_citymun');
$brgyCols = Illuminate\Support\Facades\Schema::getColumnListing('ph_brgy');
file_put_contents('cols.json', json_encode(compact('citymunCols', 'brgyCols'), JSON_PRETTY_PRINT));
