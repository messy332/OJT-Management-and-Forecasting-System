<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DailyTimeRecord;

class RecalculateDtrHours extends Command
{
    protected $signature = 'dtr:recalculate {--student_id=}';
    protected $description = 'Recalculate total_hours for all DTR records';

    public function handle()
    {
        $this->info('Recalculating DTR hours...');
        
        $query = DailyTimeRecord::query();
        
        if ($studentId = $this->option('student_id')) {
            $query->where('student_id', $studentId);
            $this->info("Filtering for student: {$studentId}");
        }
        
        $records = $query->get();
        $bar = $this->output->createProgressBar($records->count());
        $bar->start();
        
        $updated = 0;
        foreach ($records as $record) {
            $oldHours = $record->total_hours;
            $newHours = $record->calculateTotalHours();
            
            if ($oldHours != $newHours) {
                $record->total_hours = $newHours;
                $record->save(); // This will trigger the model events
                $updated++;
                
                $this->newLine();
                $this->line("  {$record->student_id} ({$record->date}): {$oldHours}h → {$newHours}h");
            }
            
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine(2);
        $this->info("Recalculation completed! Updated {$updated} records.");
        
        return 0;
    }
}
