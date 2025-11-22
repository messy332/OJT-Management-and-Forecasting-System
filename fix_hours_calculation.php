<?php
/**
 * Script to fix hours_rendered calculation for all OJT students
 * Run this with: php artisan tinker < fix_hours_calculation.php
 */

use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;

echo "Starting hours recalculation...\n\n";

$allOjt = OjtInfomation::all();
$fixed = 0;
$errors = 0;

foreach ($allOjt as $ojt) {
    try {
        // Calculate total hours from DTR records
        $totalHours = DailyTimeRecord::where('ojt_id', $ojt->ojt_id)
            ->sum('total_hours');
        
        $oldHours = $ojt->hours_rendered;
        $ojt->hours_rendered = round($totalHours, 2);
        $ojt->save();
        
        if ($oldHours != $totalHours) {
            echo "Fixed OJT ID {$ojt->ojt_id}: {$oldHours} -> {$totalHours} hours\n";
            $fixed++;
        }
    } catch (Exception $e) {
        echo "Error fixing OJT ID {$ojt->ojt_id}: " . $e->getMessage() . "\n";
        $errors++;
    }
}

echo "\n";
echo "Recalculation complete!\n";
echo "Fixed: {$fixed} records\n";
echo "Errors: {$errors} records\n";
