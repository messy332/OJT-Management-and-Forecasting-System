<?php

/**
 * Script to update all OJT records to require 486 hours
 * Run this file directly: php update_hours_to_486.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;

try {
    echo "Updating all OJT records to require 486 hours...\n";
    
    // Get count before update
    $totalRecords = DB::table('ojt_infomation')->count();
    echo "Found {$totalRecords} OJT records\n";
    
    // Update all records
    $updated = DB::table('ojt_infomation')
        ->update(['required_ojt_hours' => 486]);
    
    echo "✓ Successfully updated {$updated} records to 486 hours\n";
    
    // Verify the update
    $verification = DB::table('ojt_infomation')
        ->selectRaw('
            COUNT(*) as total,
            MIN(required_ojt_hours) as min_hours,
            MAX(required_ojt_hours) as max_hours
        ')
        ->first();
    
    echo "\nVerification:\n";
    echo "- Total records: {$verification->total}\n";
    echo "- Min hours: {$verification->min_hours}\n";
    echo "- Max hours: {$verification->max_hours}\n";
    
    if ($verification->min_hours == 486 && $verification->max_hours == 486) {
        echo "\n✓ All records successfully updated to 486 hours!\n";
    } else {
        echo "\n⚠ Warning: Some records may not have been updated correctly\n";
    }
    
} catch (Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
