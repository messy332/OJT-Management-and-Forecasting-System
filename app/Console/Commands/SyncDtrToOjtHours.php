<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DailyTimeRecord;
use App\Models\OjtInfomation;
use Illuminate\Support\Facades\DB;

class SyncDtrToOjtHours extends Command
{
    protected $signature = 'dtr:sync-hours {--student_id=}';
    protected $description = 'Sync daily time record hours to OJT hours_rendered';

    public function handle()
    {
        $this->info('Starting DTR to OJT hours synchronization...');
        
        $studentId = $this->option('student_id');
        
        if ($studentId) {
            $this->syncStudent($studentId);
        } else {
            $this->syncAllStudents();
        }
        
        $this->info('Synchronization completed!');
        return 0;
    }
    
    private function syncStudent($studentId)
    {
        $this->info("Syncing hours for student: {$studentId}");
        
        // Get all OJT records for this student
        $ojtRecords = OjtInfomation::where('student_id', $studentId)->get();
        
        if ($ojtRecords->isEmpty()) {
            $this->warn("No OJT records found for student {$studentId}");
            return;
        }
        
        foreach ($ojtRecords as $ojt) {
            $this->syncOjtRecord($ojt);
        }
    }
    
    private function syncAllStudents()
    {
        $this->info('Syncing hours for all students...');
        
        $ojtRecords = OjtInfomation::all();
        $bar = $this->output->createProgressBar($ojtRecords->count());
        $bar->start();
        
        foreach ($ojtRecords as $ojt) {
            $this->syncOjtRecord($ojt);
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
    }
    
    private function syncOjtRecord($ojt)
    {
        // Calculate total hours from DTR records
        $totalHours = DailyTimeRecord::where('student_id', $ojt->student_id)
            ->where('ojt_id', $ojt->ojt_id)
            ->sum('total_hours');
        
        // If no ojt_id match, try by student_id only
        if ($totalHours == 0) {
            $totalHours = DailyTimeRecord::where('student_id', $ojt->student_id)
                ->sum('total_hours');
        }
        
        $oldHours = $ojt->hours_rendered ?? 0;
        $newHours = round($totalHours, 2);
        
        if ($oldHours != $newHours) {
            $ojt->hours_rendered = $newHours;
            $ojt->save();
            
            $this->line("  Updated {$ojt->student_id}: {$oldHours}h → {$newHours}h");
        }
    }
}
