<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Checking for Duplicate Records in PostgreSQL Database ===\n\n";

// Define tables and their unique key columns
$tables = [
    'users' => ['email'],
    'roles' => ['role_name'],
    'personal_information' => ['student_id', 'per_id'],
    'school_information' => ['school_id'],
    'ojt_infomation' => ['ojt_id'],
    'offices' => ['office_name'],
    'daily_time_records' => ['student_id', 'date'],
    'tasks' => ['id'],
    'announcements' => ['id'],
];

$duplicatesFound = false;

foreach ($tables as $table => $uniqueColumns) {
    echo "Checking table: {$table}\n";
    echo str_repeat("-", 60) . "\n";
    
    try {
        // Check if table exists
        $tableExists = DB::select("SELECT EXISTS (
            SELECT FROM information_schema.tables 
            WHERE table_schema = 'public' 
            AND table_name = ?
        )", [$table]);
        
        if (!$tableExists[0]->exists) {
            echo "  ⚠️  Table does not exist, skipping...\n\n";
            continue;
        }
        
        // Get total count
        $totalCount = DB::table($table)->count();
        echo "  Total records: {$totalCount}\n";
        
        if ($totalCount == 0) {
            echo "  ✅ No records to check\n\n";
            continue;
        }
        
        // Check for duplicates based on unique columns
        foreach ($uniqueColumns as $column) {
            // Check if column exists
            $columnExists = DB::select("SELECT EXISTS (
                SELECT FROM information_schema.columns 
                WHERE table_schema = 'public' 
                AND table_name = ? 
                AND column_name = ?
            )", [$table, $column]);
            
            if (!$columnExists[0]->exists) {
                echo "  ⚠️  Column '{$column}' does not exist, skipping...\n";
                continue;
            }
            
            // Find duplicates
            $duplicates = DB::table($table)
                ->select($column, DB::raw('COUNT(*) as duplicate_count'))
                ->whereNotNull($column)
                ->groupBy($column)
                ->havingRaw('COUNT(*) > 1')
                ->get();
            
            if ($duplicates->count() > 0) {
                $duplicatesFound = true;
                echo "  ❌ Found duplicates in column '{$column}':\n";
                foreach ($duplicates as $dup) {
                    echo "     - {$column} = '{$dup->$column}' appears {$dup->duplicate_count} times\n";
                    
                    // Show the duplicate records
                    $records = DB::table($table)
                        ->where($column, $dup->$column)
                        ->get();
                    
                    foreach ($records as $record) {
                        echo "       ID: {$record->id}";
                        if (isset($record->created_at)) {
                            echo " | Created: {$record->created_at}";
                        }
                        echo "\n";
                    }
                }
            } else {
                echo "  ✅ No duplicates in column '{$column}'\n";
            }
        }
        
        echo "\n";
        
    } catch (\Exception $e) {
        echo "  ❌ Error checking table: " . $e->getMessage() . "\n\n";
    }
}

echo "\n" . str_repeat("=", 60) . "\n";

if ($duplicatesFound) {
    echo "❌ DUPLICATES FOUND - Review the output above\n";
    echo "\nTo remove duplicates, run: php remove_duplicates.php\n";
} else {
    echo "✅ NO DUPLICATES FOUND - All tables are clean!\n";
}

echo str_repeat("=", 60) . "\n";
