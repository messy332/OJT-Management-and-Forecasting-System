<?php

/**
 * Final Record Count Verification
 * Run this after importing data to PostgreSQL
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

echo "\n";
echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║          FINAL RECORD COUNT VERIFICATION                   ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

$currentConnection = Config::get('database.default');
echo "Current database: {$currentConnection}\n\n";

if ($currentConnection !== 'pgsql') {
    echo "⚠️  WARNING: You are not connected to PostgreSQL!\n";
    echo "Current connection: {$currentConnection}\n\n";
    echo "Please update your .env file to use PostgreSQL:\n";
    echo "  DB_CONNECTION=pgsql\n\n";
    exit(1);
}

$tables = [
    'roles' => 6,
    'users' => 3,
    'personal_information' => 103,
    'school_information' => 103,
    'ojt_infomation' => 101,
    'offices' => 0,
    'daily_time_records' => 1064,
    'tasks' => 0,
    'announcements' => 0,
    'cache' => 2,
];

echo "Verifying PostgreSQL record counts...\n\n";
echo str_pad("Table", 30) . str_pad("Expected", 12) . str_pad("Actual", 12) . "Status\n";
echo str_repeat("=", 60) . "\n";

$allMatch = true;
$totalExpected = 0;
$totalActual = 0;

foreach ($tables as $table => $expected) {
    $totalExpected += $expected;
    
    try {
        $actual = DB::table($table)->count();
        $totalActual += $actual;
        
        $match = ($expected == $actual);
        $status = $match ? '✓ PASS' : '✗ FAIL';
        
        if (!$match) {
            $allMatch = false;
        }
        
        echo str_pad($table, 30) . 
             str_pad($expected, 12, ' ', STR_PAD_LEFT) . 
             str_pad($actual, 12, ' ', STR_PAD_LEFT) . 
             "  {$status}\n";
             
    } catch (Exception $e) {
        echo str_pad($table, 30) . 
             str_pad($expected, 12, ' ', STR_PAD_LEFT) . 
             "ERROR\n";
        $allMatch = false;
    }
}

echo str_repeat("=", 60) . "\n";
echo str_pad("TOTAL", 30) . 
     str_pad($totalExpected, 12, ' ', STR_PAD_LEFT) . 
     str_pad($totalActual, 12, ' ', STR_PAD_LEFT);

if ($totalExpected == $totalActual) {
    echo "  ✓ PASS\n";
} else {
    echo "  ✗ FAIL\n";
    $allMatch = false;
}

echo "\n";

if ($allMatch) {
    echo "╔════════════════════════════════════════════════════════════╗\n";
    echo "║                    ✅ SUCCESS!                             ║\n";
    echo "║                                                            ║\n";
    echo "║  All {$totalExpected} records have been successfully migrated!      ║\n";
    echo "║  All table counts match exactly!                           ║\n";
    echo "║                                                            ║\n";
    echo "║  ✓ Data migration verification COMPLETE                    ║\n";
    echo "║  ✓ Ready to proceed to Step 3                              ║\n";
    echo "╚════════════════════════════════════════════════════════════╝\n";
    echo "\n";
    echo "Next steps:\n";
    echo "1. Mark task as complete in step2-data-migration-guide.md\n";
    echo "2. Update PROGRESS.md\n";
    echo "3. Proceed to step3-role-based-access-guide.md\n";
    echo "\n";
} else {
    echo "╔════════════════════════════════════════════════════════════╗\n";
    echo "║                    ⚠️  WARNING                             ║\n";
    echo "║                                                            ║\n";
    echo "║  Some record counts do not match!                          ║\n";
    echo "║  Please review the table above.                            ║\n";
    echo "║                                                            ║\n";
    echo "║  Possible solutions:                                       ║\n";
    echo "║  1. Re-run the import: php complete_migration_verification.php ║\n";
    echo "║  2. Check for errors in Laravel logs                       ║\n";
    echo "║  3. Verify PostgreSQL connection                           ║\n";
    echo "╚════════════════════════════════════════════════════════════╝\n";
    echo "\n";
}
