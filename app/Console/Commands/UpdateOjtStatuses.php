<?php

namespace App\Console\Commands;

use App\Models\OjtInfomation;
use Illuminate\Console\Command;

class UpdateOjtStatuses extends Command
{
    protected $signature = 'ojt:update-statuses';
    protected $description = 'Automatically update OJT statuses based on dates and hours';

    public function handle()
    {
        $this->info('Starting OJT status update...');
        
        $ojts = OjtInfomation::all();
        $updated = 0;
        
        foreach ($ojts as $ojt) {
            $oldStatus = $ojt->ojt_status;
            $newStatus = $ojt->auto_ojt_status;
            
            // Only update if status has changed
            if ($oldStatus !== $newStatus) {
                $ojt->ojt_status = $newStatus;
                $ojt->save();
                $updated++;
                
                $this->line("Updated OJT #{$ojt->ojt_id}: {$oldStatus} → {$newStatus}");
            }
        }
        
        $this->info("Status update complete. Updated {$updated} records.");
        
        return 0;
    }
}
