<?php

/**
 * Verify MySQL record counts
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== MySQL Database Record Counts ===\n\n";

$tables = [
    'roles',
    'users',
    'personal_information',
    'school_information',
    'ojt_infomation',
    'offices',
    'daily_time_records',
    'tasks',
    'announcements',
    'cache',
];

$totalRecords = 0;

foreach ($tables as $table) {
    try {
        $count = DB::table($table)->count();
        $totalRecords += $count;
        echo str_pad($table, 30) . ": " . str_pad($count, 6, ' ', STR_PAD_LEFT) . " records\n";
    } catch (Exception $e) {
        echo str_pad($table, 30) . ": ERROR\n";
    }
}

echo "\n" . str_repeat("-", 40) . "\n";
echo str_pad("TOTAL", 30) . ": " . str_pad($totalRecords, 6, ' ', STR_PAD_LEFT) . " records\n";
echo "\n";
