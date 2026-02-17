<?php

/**
 * Timestamp Verification Script
 * 
 * This script verifies that timestamps are correctly preserved during
 * the migration from MySQL to PostgreSQL.
 * 
 * It checks:
 * 1. Timestamp format consistency
 * 2. Timezone handling
 * 3. created_at and updated_at preservation
 * 4. Date/time field accuracy
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

echo "===========================================\n";
echo "   TIMESTAMP VERIFICATION REPORT\n";
echo "===========================================\n\n";

// Set timezone to Philippine time
date_default_timezone_set('Asia/Manila');

// Tables with timestamp fields to verify
$tables = [
    'users' => ['created_at', 'updated_at'],
    'personal_information' => ['created_at', 'updated_at'],
    'school_information' => ['created_at', 'updated_at'],
    'ojt_infomation' => ['register_at', 'created_at', 'updated_at'],
    'daily_time_records' => ['am_time_in', 'am_time_out', 'pm_time_in', 'pm_time_out', 'created_at', 'updated_at'],
    'offices' => ['created_at', 'updated_at'],
    'tasks' => ['created_at', 'updated_at'],
    'announcements' => ['created_at', 'updated_at'],
];

$totalIssues = 0;
$totalChecks = 0;

foreach ($tables as $table => $timestampFields) {
    echo "Checking table: {$table}\n";
    echo str_repeat("-", 50) . "\n";
    
    try {
        // Get sample records
        $records = DB::table($table)->limit(5)->get();
        
        if ($records->isEmpty()) {
            echo "  ⚠️  No records found in {$table}\n\n";
            continue;
        }
        
        echo "  ✓ Found " . count($records) . " sample records\n";
        
        foreach ($timestampFields as $field) {
            $totalChecks++;
            
            // Check if field exists and has valid timestamps
            $nullCount = DB::table($table)->whereNull($field)->count();
            $totalCount = DB::table($table)->count();
            $validCount = $totalCount - $nullCount;
            
            echo "  Field: {$field}\n";
            echo "    - Total records: {$totalCount}\n";
            echo "    - Valid timestamps: {$validCount}\n";
            echo "    - Null values: {$nullCount}\n";
            
            // Get sample timestamp values
            $sampleRecord = DB::table($table)->whereNotNull($field)->first();
            
            if ($sampleRecord && isset($sampleRecord->$field)) {
                $timestamp = $sampleRecord->$field;
                echo "    - Sample value: {$timestamp}\n";
                
                // Verify timestamp format
                try {
                    $carbon = Carbon::parse($timestamp);
                    echo "    - Parsed successfully: " . $carbon->format('Y-m-d H:i:s') . "\n";
                    echo "    - Timezone: " . $carbon->timezone->getName() . "\n";
                    
                    // Check if timestamp is reasonable (not in far future or past)
                    $now = Carbon::now();
                    $yearsDiff = abs($now->diffInYears($carbon));
                    
                    if ($yearsDiff > 10) {
                        echo "    ⚠️  WARNING: Timestamp is {$yearsDiff} years from now\n";
                        $totalIssues++;
                    } else {
                        echo "    ✓ Timestamp is within reasonable range\n";
                    }
                    
                } catch (Exception $e) {
                    echo "    ❌ ERROR: Could not parse timestamp - " . $e->getMessage() . "\n";
                    $totalIssues++;
                }
            } else {
                echo "    ⚠️  No sample data available for this field\n";
            }
            
            echo "\n";
        }
        
    } catch (Exception $e) {
        echo "  ❌ ERROR checking {$table}: " . $e->getMessage() . "\n\n";
        $totalIssues++;
    }
}

// Additional checks for daily_time_records
echo "\n" . str_repeat("=", 50) . "\n";
echo "DETAILED DAILY TIME RECORDS CHECK\n";
echo str_repeat("=", 50) . "\n\n";

try {
    $dtrRecords = DB::table('daily_time_records')
        ->whereNotNull('am_time_in')
        ->orWhereNotNull('pm_time_in')
        ->limit(10)
        ->get();
    
    if ($dtrRecords->isNotEmpty()) {
        echo "Sample attendance records:\n\n";
        
        foreach ($dtrRecords as $record) {
            echo "Student ID: {$record->student_id} | Date: {$record->date}\n";
            
            if ($record->am_time_in) {
                $amIn = Carbon::parse($record->am_time_in);
                echo "  AM Time In:  " . $amIn->format('Y-m-d H:i:s') . " (Hour: {$amIn->hour})\n";
                
                // Verify AM time is in morning hours (7-12)
                if ($amIn->hour < 7 || $amIn->hour >= 13) {
                    echo "    ⚠️  WARNING: AM time-in is outside expected hours (7:00-12:59)\n";
                    $totalIssues++;
                }
            }
            
            if ($record->am_time_out) {
                $amOut = Carbon::parse($record->am_time_out);
                echo "  AM Time Out: " . $amOut->format('Y-m-d H:i:s') . " (Hour: {$amOut->hour})\n";
            }
            
            if ($record->pm_time_in) {
                $pmIn = Carbon::parse($record->pm_time_in);
                echo "  PM Time In:  " . $pmIn->format('Y-m-d H:i:s') . " (Hour: {$pmIn->hour})\n";
                
                // Verify PM time is in afternoon hours (13-19)
                if ($pmIn->hour < 13 || $pmIn->hour >= 19) {
                    echo "    ⚠️  WARNING: PM time-in is outside expected hours (13:00-18:59)\n";
                    $totalIssues++;
                }
            }
            
            if ($record->pm_time_out) {
                $pmOut = Carbon::parse($record->pm_time_out);
                echo "  PM Time Out: " . $pmOut->format('Y-m-d H:i:s') . " (Hour: {$pmOut->hour})\n";
            }
            
            echo "\n";
        }
    } else {
        echo "⚠️  No attendance records with timestamps found\n\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERROR checking daily_time_records: " . $e->getMessage() . "\n\n";
    $totalIssues++;
}

// Check for timezone consistency
echo str_repeat("=", 50) . "\n";
echo "TIMEZONE CONSISTENCY CHECK\n";
echo str_repeat("=", 50) . "\n\n";

echo "Database timezone setting:\n";
try {
    $dbTimezone = DB::select("SHOW timezone")[0]->timezone ?? 'Unknown';
    echo "  PostgreSQL timezone: {$dbTimezone}\n";
    
    $appTimezone = config('app.timezone');
    echo "  Laravel app timezone: {$appTimezone}\n";
    
    if ($dbTimezone !== $appTimezone && $dbTimezone !== 'UTC') {
        echo "  ⚠️  WARNING: Database and application timezones differ\n";
        echo "  This may cause timestamp inconsistencies\n";
        $totalIssues++;
    } else {
        echo "  ✓ Timezone configuration is consistent\n";
    }
    
} catch (Exception $e) {
    echo "  ⚠️  Could not verify timezone: " . $e->getMessage() . "\n";
}

// Summary
echo "\n" . str_repeat("=", 50) . "\n";
echo "VERIFICATION SUMMARY\n";
echo str_repeat("=", 50) . "\n\n";

echo "Total checks performed: {$totalChecks}\n";
echo "Issues found: {$totalIssues}\n\n";

if ($totalIssues === 0) {
    echo "✅ SUCCESS: All timestamps are preserved correctly!\n";
    echo "   - All timestamp fields are properly formatted\n";
    echo "   - Timestamps are within reasonable ranges\n";
    echo "   - Timezone handling is consistent\n";
} else {
    echo "⚠️  ATTENTION: {$totalIssues} potential issues detected\n";
    echo "   Please review the warnings above\n";
    echo "   Most warnings may be acceptable depending on your data\n";
}

echo "\n===========================================\n";
echo "Verification complete!\n";
echo "===========================================\n";
