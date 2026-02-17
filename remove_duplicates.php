<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

echo "=== Removing Duplicate Records from PostgreSQL Database ===\n\n";

// Define tables and their unique key columns with priority rules
$tables = [
    'users' => [
        'unique_columns' => ['email'],
        'keep_priority' => 'oldest', // Keep oldest record (first created)
    ],
    'roles' => [
        'unique_columns' => ['name', 'slug'],
        'keep_priority' => 'oldest',
    ],
    'personal_information' => [
        'unique_columns' => ['student_id', 'per_id'],
        'keep_priority' => 'oldest',
    ],
    'school_information' => [
        'unique_columns' => ['school_id'],
        'keep_priority' => 'oldest',
    ],
    'ojt_infomation' => [
        'unique_columns' => ['ojt_id'],
        'keep_priority' => 'oldest',
    ],
    'offices' => [
        'unique_columns' => ['office_name'],
        'keep_priority' => 'oldest',
    ],
    'daily_time_records' => [
        'unique_columns' => ['student_id', 'date'],
        'keep_priority' => 'newest', // Keep newest for attendance records
    ],
];

$totalRemoved = 0;
$dryRun = true; // Set to false to actually delete

echo "MODE: " . ($dryRun ? "DRY RUN (no changes will be made)" : "LIVE (duplicates will be deleted)") . "\n\n";

foreach ($tables as $table => $config) {
    echo "Processing table: {$table}\n";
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
        
        $totalCount = DB::table($table)->count();
        if ($totalCount == 0) {
            echo "  ✅ No records to check\n\n";
            continue;
        }
        
        echo "  Total records: {$totalCount}\n";
        
        $uniqueColumns = $config['unique_columns'];
        $keepPriority = $config['keep_priority'];
        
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
                echo "  Found {$duplicates->count()} duplicate value(s) in column '{$column}'\n";
                
                foreach ($duplicates as $dup) {
                    $duplicateValue = $dup->$column;
                    echo "    Processing: {$column} = '{$duplicateValue}' ({$dup->duplicate_count} records)\n";
                    
                    // Get all duplicate records
                    $records = DB::table($table)
                        ->where($column, $duplicateValue)
                        ->orderBy('created_at', $keepPriority === 'oldest' ? 'asc' : 'desc')
                        ->orderBy('id', 'asc')
                        ->get();
                    
                    // Keep the first one based on priority
                    $keepRecord = $records->first();
                    $removeRecords = $records->slice(1);
                    
                    echo "      ✅ Keeping: ID {$keepRecord->id}";
                    if (isset($keepRecord->created_at)) {
                        echo " (created: {$keepRecord->created_at})";
                    }
                    echo "\n";
                    
                    foreach ($removeRecords as $removeRecord) {
                        echo "      ❌ Removing: ID {$removeRecord->id}";
                        if (isset($removeRecord->created_at)) {
                            echo " (created: {$removeRecord->created_at})";
                        }
                        echo "\n";
                        
                        if (!$dryRun) {
                            DB::table($table)->where('id', $removeRecord->id)->delete();
                            $totalRemoved++;
                        }
                    }
                }
            } else {
                echo "  ✅ No duplicates in column '{$column}'\n";
            }
        }
        
        echo "\n";
        
    } catch (\Exception $e) {
        echo "  ❌ Error processing table: " . $e->getMessage() . "\n\n";
    }
}

echo str_repeat("=", 60) . "\n";

if ($dryRun) {
    echo "DRY RUN COMPLETE - No changes were made\n";
    if ($totalRemoved > 0) {
        echo "Would have removed {$totalRemoved} duplicate record(s)\n";
        echo "\nTo actually remove duplicates, edit this script and set \$dryRun = false\n";
    } else {
        echo "✅ NO DUPLICATES FOUND - Database is clean!\n";
    }
} else {
    echo "REMOVAL COMPLETE\n";
    echo "Removed {$totalRemoved} duplicate record(s)\n";
}

echo str_repeat("=", 60) . "\n";
