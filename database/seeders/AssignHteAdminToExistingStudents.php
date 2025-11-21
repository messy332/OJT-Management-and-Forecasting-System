<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\OjtInfomation;
use App\Models\User;
use App\Models\Role;

class AssignHteAdminToExistingStudents extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * This seeder assigns the default HTE Admin to all existing students
     * who don't have an HTE Admin assigned yet.
     */
    public function run(): void
    {
        // Get the first HTE Admin user
        $hteAdmin = User::whereHas('role', function($q) {
            $q->where('slug', 'hte_admin');
        })->first();
        
        if (!$hteAdmin) {
            $this->command->error('No HTE Admin found in the system. Please run HteAdminSeeder first.');
            return;
        }
        
        $this->command->info("Using HTE Admin: {$hteAdmin->name}");
        
        // Find all OJT records without an HTE Admin assigned
        $studentsWithoutHteAdmin = OjtInfomation::whereNull('hte_admin_fname')
            ->orWhere('hte_admin_fname', '')
            ->get();
        
        $count = $studentsWithoutHteAdmin->count();
        
        if ($count === 0) {
            $this->command->info('All students already have an HTE Admin assigned.');
            return;
        }
        
        $this->command->info("Found {$count} students without HTE Admin. Assigning...");
        
        // Update all records
        foreach ($studentsWithoutHteAdmin as $ojt) {
            $ojt->hte_admin_fname = $hteAdmin->name;
            $ojt->save();
        }
        
        $this->command->info("Successfully assigned HTE Admin '{$hteAdmin->name}' to {$count} students.");
    }
}
