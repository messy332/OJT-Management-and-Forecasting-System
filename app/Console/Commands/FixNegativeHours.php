<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;

class FixNegativeHours extends Command
{
    protected $signature = 'ojt:fix-negative-hours';
    protected $description = 'Fix negative hours_rendered values by recalculating from DTR records';

    public function handle()
    {
        $this->info('Scanning for negative hours...');
        
        // Find all OJT records with negative hours
        $negativeRecords = OjtInfomation::where('hours_rendered', '<', 0)->get();
        
        if ($negativeRecords->isEmpty()) {
            $this->info('No negative hours found!');
            return 0;
        }
        
        $this->info("Found {$negativeRecords->count()} records with negative hours");
        $this->newLine();
        
        $fixed = 0;
        $errors = 0;
        
        foreach ($negativeRecords as $ojt) {
            try {
                $oldHours = $ojt->hours_rendered;
                
                // Calculate actual hours from DTR
                $actualHours = DailyTimeRecord::where('ojt_id', $ojt->ojt_id)
                    ->sum('total_hours');
                
                // If no DTR records and hours is negative, it might be the absolute value
                if ($actualHours == 0 && $oldHours < 0) {
                    // Check if the negative value should be positive
                    $this->warn("OJT ID {$ojt->ojt_id}: No DTR records found");
                    $this->warn("  Current value: {$oldHours}");
                    $this->warn("  Suggested: " . abs($oldHours) . " (absolute value)");
                    
                    if ($this->confirm("Convert {$oldHours} to " . abs($oldHours) . "?", true)) {
                        $ojt->hours_rendered = abs($oldHours);
                        $ojt->save();
                        $this->info("  ✓ Fixed: {$oldHours} → " . abs($oldHours));
                        $fixed++;
                    }
                } else {
                    // Recalculate from DTR
                    $ojt->hours_rendered = round($actualHours, 2);
                    $ojt->save();
                    $this->info("OJT ID {$ojt->ojt_id}: {$oldHours} → {$actualHours} (from DTR)");
                    $fixed++;
                }
                
            } catch (\Exception $e) {
                $this->error("Error fixing OJT ID {$ojt->ojt_id}: " . $e->getMessage());
                $errors++;
            }
        }
        
        $this->newLine();
        $this->info("Summary:");
        $this->info("  Fixed: {$fixed} records");
        if ($errors > 0) {
            $this->error("  Errors: {$errors} records");
        }
        
        return 0;
    }
}
