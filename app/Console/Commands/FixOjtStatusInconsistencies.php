<?php

namespace App\Console\Commands;

use App\Models\OjtInfomation;
use Illuminate\Console\Command;

class FixOjtStatusInconsistencies extends Command
{
    protected $signature = 'ojt:fix-status-inconsistencies';
    protected $description = 'Fix OJT status inconsistencies by ensuring manual_status_override flag is properly set';

    public function handle()
    {
        $this->info('Checking for OJT status inconsistencies...');

        $ojts = OjtInfomation::all();
        $fixed = 0;

        foreach ($ojts as $ojt) {
            $autoStatus = $ojt->auto_ojt_status;
            $currentStatus = $ojt->ojt_status;

            // If status differs from auto-calculated status but manual_status_override is false
            if ($currentStatus !== $autoStatus && !$ojt->manual_status_override) {
                $this->warn("OJT ID {$ojt->ojt_id}: Status is '{$currentStatus}' but auto-calculated is '{$autoStatus}'");
                $this->info("  Setting manual_status_override to true to preserve current status");
                
                $ojt->manual_status_override = true;
                $ojt->status_last_modified = now();
                $ojt->save();
                
                $fixed++;
            }
        }

        $this->info("Fixed {$fixed} OJT records with status inconsistencies.");
        return 0;
    }
}
