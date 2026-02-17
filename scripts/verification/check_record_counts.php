<?php

/**
 * Script to check and compare record counts between MySQL and PostgreSQL
 * This verifies that data migration was successful
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

echo "=== Database Record Count Verification ===\n\n";

// Tables to check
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

$results = [];

// Check MySQL counts
echo "Checking MySQL database (nextgen)...\n";
Config::set('database.default', 'mysql');
$mysqlCounts = [];

foreach ($tables as $table) {
    try {
        $count = DB::table($table)->count();
        $mysqlCounts[$table] = $count;
        echo "  ✓ {$table}: {$count} records\n";
    } catch (Exception $e) {
        $mysqlCounts[$table] = 'ERROR: ' . $e->getMessage();
        echo "  ✗ {$table}: ERROR - {$e->getMessage()}\n";
    }
}

echo "\n";

// Check PostgreSQL counts
echo "Checking PostgreSQL database (Supabase)...\n";

// Try to read from current .env if it has pgsql configured
$envHost = env('DB_HOST');
$envConnection = env('DB_CONNECTION');

if ($envConnection === 'pgsql' && $envHost) {
    // Use current .env PostgreSQL configuration
    $pgConfig = [
        'driver' => 'pgsql',
        'host' => env('DB_HOST'),
        'port' => env('DB_PORT', '5432'),
        'database' => env('DB_DATABASE', 'postgres'),
        'username' => env('DB_USERNAME', 'postgres'),
        'password' => env('DB_PASSWORD'),
        'charset' => 'utf8',
        'prefix' => '',
        'schema' => 'public',
        'sslmode' => env('DB_SSLMODE', 'require'),
    ];
    echo "Using PostgreSQL configuration from .env file\n";
} else {
    // Fallback to hardcoded values
    $pgConfig = [
        'driver' => 'pgsql',
        'host' => 'aws-0-ap-southeast-1.pooler.supabase.com',
        'port' => '6543',
        'database' => 'postgres',
        'username' => 'postgres.pwwbocrcjkhlqzkxytks',
        'password' => 'Parminder#1010',
        'charset' => 'utf8',
        'prefix' => '',
        'schema' => 'public',
        'sslmode' => 'require',
    ];
    echo "Using fallback PostgreSQL configuration (pooler)\n";
}

Config::set('database.connections.pgsql_check', $pgConfig);
Config::set('database.default', 'pgsql_check');

$pgsqlCounts = [];

foreach ($tables as $table) {
    try {
        $count = DB::table($table)->count();
        $pgsqlCounts[$table] = $count;
        echo "  ✓ {$table}: {$count} records\n";
    } catch (Exception $e) {
        $pgsqlCounts[$table] = 'ERROR: ' . $e->getMessage();
        echo "  ✗ {$table}: ERROR - {$e->getMessage()}\n";
    }
}

echo "\n";

// Compare results
echo "=== Comparison Results ===\n\n";
echo str_pad("Table", 30) . str_pad("MySQL", 15) . str_pad("PostgreSQL", 15) . "Status\n";
echo str_repeat("-", 75) . "\n";

$allMatch = true;

foreach ($tables as $table) {
    $mysqlCount = $mysqlCounts[$table] ?? 'N/A';
    $pgsqlCount = $pgsqlCounts[$table] ?? 'N/A';
    
    $status = '✓ Match';
    if (is_string($mysqlCount) || is_string($pgsqlCount)) {
        $status = '✗ Error';
        $allMatch = false;
    } elseif ($mysqlCount !== $pgsqlCount) {
        $status = '✗ Mismatch';
        $allMatch = false;
    }
    
    echo str_pad($table, 30) . 
         str_pad((string)$mysqlCount, 15) . 
         str_pad((string)$pgsqlCount, 15) . 
         $status . "\n";
}

echo "\n";

if ($allMatch) {
    echo "✅ SUCCESS: All tables have matching record counts!\n";
    echo "Data migration verification complete.\n";
} else {
    echo "⚠️  WARNING: Some tables have mismatched counts or errors.\n";
    echo "Please review the comparison above and re-run data migration if needed.\n";
}

echo "\n";
