<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;

class RecalculateOjtHours extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ojt:recalculate-hours';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Recalculate hours_rendered for all OJT students based on their DTR records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting OJT hours recalculation...');
        $this->newLine();
        
        // Step 1: Recalculate all DTR total_hours
        $this->info('Step 1: Recalculating DTR total_hours...');
        $dtrs = DailyTimeRecord::all();
        $dtrUpdated = 0;
        
        foreach ($dtrs as $dtr) {
            $oldHours = $dtr->total_hours;
            $newHours = $dtr->calculateTotalHours();
            
            if ($oldHours != $newHours) {
                $dtr->total_hours = $newHours;
                // Save without triggering the booted event to avoid recursive updates
                $dtr->saveQuietly();
                $dtrUpdated++;
            }
        }
        
        $this->info("Updated {$dtrUpdated} DTR records out of {$dtrs->count()} total.");
        $this->newLine();
        
        // Step 2: Recalculate OJT hours_rendered
        $this->info('Step 2: Recalculating OJT hours_rendered...');
        $ojts = OjtInfomation::all();
        $ojtUpdated = 0;
        $unchanged = 0;
        
        $this->info("Found {$ojts->count()} OJT records to process.");
        $this->newLine();
        
        foreach ($ojts as $ojt) {
            // Calculate total hours from all DTR records for this OJT
            $totalHours = DailyTimeRecord::where('ojt_id', $ojt->ojt_id)
                ->sum('total_hours');
            
            $totalHours = round($totalHours, 2);
            
            $oldHours = $ojt->hours_rendered ?? 0;
            
            if ($oldHours != $totalHours) {
                $ojt->hours_rendered = $totalHours;
                $ojt->save();
                
                $this->line("OJT ID {$ojt->ojt_id} (Student: {$ojt->student_id}): Updated from {$oldHours}h to {$totalHours}h");
                $ojtUpdated++;
            } else {
                $unchanged++;
            }
        }
        
        $this->newLine();
        $this->info("Recalculation complete!");
        $this->info("DTR records updated: {$dtrUpdated}");
        $this->info("OJT records updated: {$ojtUpdated}");
        $this->info("OJT records unchanged: {$unchanged}");
        
        return Command::SUCCESS;
    }
}
