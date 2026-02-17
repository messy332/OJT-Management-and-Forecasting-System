<?php

/**
 * Complete Data Migration Verification Script
 * This script will:
 * 1. Show current MySQL counts
 * 2. Guide you to switch to PostgreSQL
 * 3. Import data to PostgreSQL
 * 4. Verify counts match
 */

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\File;

echo "╔════════════════════════════════════════════════════════════╗\n";
echo "║     DATA MIGRATION VERIFICATION & IMPORT TOOL              ║\n";
echo "╚════════════════════════════════════════════════════════════╝\n\n";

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

// Step 1: Check current database connection
$currentConnection = Config::get('database.default');
echo "Current database connection: {$currentConnection}\n\n";

if ($currentConnection === 'mysql') {
    echo "═══ STEP 1: MySQL Data Export (Already Complete) ═══\n\n";
    
    $exportPath = storage_path('app/mysql_export.json');
    if (File::exists($exportPath)) {
        $fileSize = File::size($exportPath);
        echo "✓ Export file exists: {$exportPath}\n";
        echo "✓ File size: " . number_format($fileSize) . " bytes\n\n";
        
        // Show MySQL counts
        echo "MySQL Record Counts:\n";
        echo str_repeat("-", 40) . "\n";
        $totalMySQL = 0;
        foreach ($tables as $table) {
            try {
                $count = DB::table($table)->count();
                $totalMySQL += $count;
                echo str_pad($table, 30) . ": " . str_pad($count, 6, ' ', STR_PAD_LEFT) . "\n";
            } catch (Exception $e) {
                echo str_pad($table, 30) . ": ERROR\n";
            }
        }
        echo str_repeat("-", 40) . "\n";
        echo str_pad("TOTAL", 30) . ": " . str_pad($totalMySQL, 6, ' ', STR_PAD_LEFT) . "\n\n";
        
        echo "═══ NEXT STEPS ═══\n\n";
        echo "To import data to PostgreSQL:\n\n";
        echo "1. Update your .env file:\n";
        echo "   Change: DB_CONNECTION=mysql\n";
        echo "   To:     DB_CONNECTION=pgsql\n\n";
        echo "2. Add PostgreSQL connection details:\n";
        echo "   DB_HOST=db.pwwbocrcjkhlqzkxytks.supabase.co\n";
        echo "   DB_PORT=5432\n";
        echo "   DB_DATABASE=postgres\n";
        echo "   DB_USERNAME=postgres\n";
        echo "   DB_PASSWORD=Parminder#1010\n";
        echo "   DB_SSLMODE=require\n\n";
        echo "3. Run this script again to import and verify\n\n";
        
    } else {
        echo "✗ Export file not found. Run export first:\n";
        echo "   php export_data_direct.php\n\n";
    }
    
} elseif ($currentConnection === 'pgsql') {
    echo "═══ STEP 2: PostgreSQL Data Import ═══\n\n";
    
    $exportPath = storage_path('app/mysql_export.json');
    if (!File::exists($exportPath)) {
        echo "✗ ERROR: Export file not found!\n";
        echo "Please switch back to MySQL and run: php export_data_direct.php\n\n";
        exit(1);
    }
    
    echo "Reading export file...\n";
    $json = File::get($exportPath);
    $data = json_decode($json, true);
    
    if (!$data) {
        echo "✗ ERROR: Could not parse export file!\n\n";
        exit(1);
    }
    
    echo "✓ Export file loaded successfully\n\n";
    
    // Check if data already exists
    echo "Checking current PostgreSQL state...\n";
    $hasData = false;
    foreach ($tables as $table) {
        try {
            $count = DB::table($table)->count();
            if ($count > 0) {
                $hasData = true;
                echo "  {$table}: {$count} records (already has data)\n";
            }
        } catch (Exception $e) {
            echo "  {$table}: ERROR - " . $e->getMessage() . "\n";
        }
    }
    
    if ($hasData) {
        echo "\n⚠️  WARNING: PostgreSQL database already contains data!\n";
        echo "Do you want to proceed with import? This may create duplicates.\n";
        echo "Type 'yes' to continue or 'no' to skip: ";
        $handle = fopen("php://stdin", "r");
        $line = fgets($handle);
        if (trim($line) !== 'yes') {
            echo "Import cancelled.\n\n";
            fclose($handle);
            
            // Show comparison anyway
            echo "═══ CURRENT RECORD COUNTS ═══\n\n";
            echo str_pad("Table", 30) . "PostgreSQL\n";
            echo str_repeat("-", 45) . "\n";
            $totalPG = 0;
            foreach ($tables as $table) {
                try {
                    $count = DB::table($table)->count();
                    $totalPG += $count;
                    echo str_pad($table, 30) . str_pad($count, 10, ' ', STR_PAD_LEFT) . "\n";
                } catch (Exception $e) {
                    echo str_pad($table, 30) . "ERROR\n";
                }
            }
            echo str_repeat("-", 45) . "\n";
            echo str_pad("TOTAL", 30) . str_pad($totalPG, 10, ' ', STR_PAD_LEFT) . "\n\n";
            exit(0);
        }
        fclose($handle);
    }
    
    echo "\nStarting import...\n\n";
    
    // Disable foreign key checks
    try {
        DB::statement('SET CONSTRAINTS ALL DEFERRED');
    } catch (Exception $e) {
        echo "Note: Could not defer constraints: " . $e->getMessage() . "\n";
    }
    
    $importedCounts = [];
    
    foreach ($data as $table => $records) {
        if (empty($records)) {
            echo "⊘ Skipping {$table} (no records)\n";
            $importedCounts[$table] = 0;
            continue;
        }
        
        echo "Importing {$table}... ";
        
        try {
            // Convert stdClass objects to arrays
            $records = array_map(function($record) {
                return (array) $record;
            }, $records);
            
            $count = 0;
            // Insert in chunks
            foreach (array_chunk($records, 100) as $chunk) {
                DB::table($table)->insert($chunk);
                $count += count($chunk);
            }
            
            $importedCounts[$table] = $count;
            echo "✓ {$count} records\n";
            
        } catch (Exception $e) {
            echo "✗ ERROR: " . $e->getMessage() . "\n";
            $importedCounts[$table] = 'ERROR';
        }
    }
    
    echo "\n═══ IMPORT COMPLETE ═══\n\n";
    
    // Verify counts
    echo "═══ VERIFICATION ═══\n\n";
    echo str_pad("Table", 30) . str_pad("Imported", 12) . str_pad("Current", 12) . "Status\n";
    echo str_repeat("-", 60) . "\n";
    
    $allMatch = true;
    foreach ($tables as $table) {
        $imported = $importedCounts[$table] ?? 0;
        try {
            $current = DB::table($table)->count();
            $status = ($imported == $current) ? '✓ Match' : '✗ Mismatch';
            if ($status !== '✓ Match') $allMatch = false;
            
            echo str_pad($table, 30) . 
                 str_pad($imported, 12, ' ', STR_PAD_LEFT) . 
                 str_pad($current, 12, ' ', STR_PAD_LEFT) . 
                 "  {$status}\n";
        } catch (Exception $e) {
            echo str_pad($table, 30) . 
                 str_pad($imported, 12, ' ', STR_PAD_LEFT) . 
                 "ERROR\n";
            $allMatch = false;
        }
    }
    
    echo "\n";
    
    if ($allMatch) {
        echo "✅ SUCCESS! All data migrated successfully!\n\n";
    } else {
        echo "⚠️  Some tables have mismatches. Please review above.\n\n";
    }
}

echo "═══════════════════════════════════════════════════════════\n\n";
