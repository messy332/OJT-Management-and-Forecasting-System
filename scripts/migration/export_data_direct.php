<?php

/**
 * Direct data export from MySQL
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

echo "=== Exporting MySQL Data ===\n\n";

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

$exports = [];

foreach ($tables as $table) {
    try {
        $data = DB::table($table)->get()->toArray();
        $exports[$table] = $data;
        echo "✓ Exported {$table}: " . count($data) . " records\n";
    } catch (Exception $e) {
        echo "✗ Error exporting {$table}: " . $e->getMessage() . "\n";
    }
}

echo "\nSaving to file...\n";

try {
    $json = json_encode($exports, JSON_PRETTY_PRINT);
    $path = storage_path('app/mysql_export.json');
    File::put($path, $json);
    echo "✓ Data exported successfully to: {$path}\n";
    echo "✓ File size: " . number_format(strlen($json)) . " bytes\n";
} catch (Exception $e) {
    echo "✗ Error saving file: " . $e->getMessage() . "\n";
}

echo "\n";
