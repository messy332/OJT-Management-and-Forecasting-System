<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\OjtInfomation;
use App\Models\PersonalInformation;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FixCoordinatorAssignments extends Command
{
    protected $signature = 'fix:coordinator-assignments 
                            {--check : Only check, do not fix}
                            {--coordinator= : Coordinator name to assign to}
                            {--student= : Specific student ID to fix}';

    protected $description = 'Fix coordinator assignments for students';

    public function handle()
    {
        $this->info('Checking coordinator assignments...');
        $this->newLine();

        // Get all coordinators
        $coordinators = User::whereHas('role', function($q) {
            $q->where('slug', 'coordinator');
        })->get();

        $this->info('Available Coordinators:');
        foreach ($coordinators as $coordinator) {
            $this->line("  - {$coordinator->name} ({$coordinator->email})");
        }
        $this->newLine();

        // Get distinct coordinator names in ojt_infomation
        $assignedCoordinators = DB::table('ojt_infomation')
            ->select('coordinator_fname', DB::raw('COUNT(*) as student_count'))
            ->whereNotNull('coordinator_fname')
            ->groupBy('coordinator_fname')
            ->get();

        $this->info('Coordinator Assignments in Database:');
        foreach ($assignedCoordinators as $assigned) {
            $this->line("  - {$assigned->coordinator_fname}: {$assigned->student_count} students");
        }
        $this->newLine();

        // Check for students without coordinator
        $unassigned = OjtInfomation::whereNull('coordinator_fname')
            ->orWhere('coordinator_fname', '')
            ->count();

        if ($unassigned > 0) {
            $this->warn("Found {$unassigned} students without a coordinator assigned!");
        }

        // If checking for specific student
        if ($this->option('student')) {
            $studentId = $this->option('student');
            $this->info("Checking student: {$studentId}");
            
            $personal = PersonalInformation::where('student_id', $studentId)
                ->orWhere('fname', 'like', "%{$studentId}%")
                ->orWhere('lname', 'like', "%{$studentId}%")
                ->first();

            if (!$personal) {
                $this->error("Student not found!");
                return 1;
            }

            $this->info("Found: {$personal->fname} {$personal->lname} ({$personal->student_id})");

            $ojt = OjtInfomation::where('student_id', $personal->student_id)->first();
            if ($ojt) {
                $this->line("  Current Coordinator: " . ($ojt->coordinator_fname ?: 'NONE'));
                $this->line("  HTE Admin: " . ($ojt->hte_admin_fname ?: 'NONE'));
                $this->line("  Status: {$ojt->ojt_status}");
            } else {
                $this->error("  No OJT record found!");
            }
            $this->newLine();
        }

        // If not just checking, perform fix
        if (!$this->option('check')) {
            $coordinatorName = $this->option('coordinator');
            
            if (!$coordinatorName) {
                $coordinatorName = $this->ask('Enter the coordinator name to assign students to');
            }

            if (!$coordinatorName) {
                $this->error('Coordinator name is required!');
                return 1;
            }

            // Verify coordinator exists
            $coordinator = User::whereHas('role', function($q) {
                $q->where('slug', 'coordinator');
            })->where('name', $coordinatorName)->first();

            if (!$coordinator) {
                $this->warn("Warning: No coordinator user found with name '{$coordinatorName}'");
                if (!$this->confirm('Continue anyway?')) {
                    return 1;
                }
            }

            if ($this->option('student')) {
                // Fix specific student
                $studentId = $this->option('student');
                $personal = PersonalInformation::where('student_id', $studentId)
                    ->orWhere('fname', 'like', "%{$studentId}%")
                    ->orWhere('lname', 'like', "%{$studentId}%")
                    ->first();

                if ($personal) {
                    $updated = OjtInfomation::where('student_id', $personal->student_id)
                        ->update(['coordinator_fname' => $coordinatorName]);
                    
                    if ($updated) {
                        $this->info("✓ Updated {$personal->fname} {$personal->lname} to coordinator: {$coordinatorName}");
                    } else {
                        $this->error("Failed to update student");
                    }
                }
            } else {
                // Fix all unassigned students
                if ($this->confirm("Assign all {$unassigned} unassigned students to '{$coordinatorName}'?")) {
                    $updated = OjtInfomation::whereNull('coordinator_fname')
                        ->orWhere('coordinator_fname', '')
                        ->update(['coordinator_fname' => $coordinatorName]);
                    
                    $this->info("✓ Updated {$updated} students");
                }
            }
        }

        $this->newLine();
        $this->info('Done!');
        return 0;
    }
}
