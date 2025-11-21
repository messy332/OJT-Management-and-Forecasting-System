<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RefreshOjtStudentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * This master seeder will:
     * 1. Delete all existing OJT students
     * 2. Recreate fresh OJT students
     * 
     * PRESERVES: Super Admin, HTE Admin, Coordinator, Supervisor accounts
     */
    public function run(): void
    {
        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════════════════════');
        $this->command->info('   OJT STUDENT REFRESH PROCESS');
        $this->command->info('═══════════════════════════════════════════════════════════');
        $this->command->info('');
        $this->command->warn('⚠️  WARNING: This will DELETE all existing OJT students!');
        $this->command->warn('⚠️  Admin accounts (Super Admin, HTE Admin, Coordinator, Supervisor) will be PRESERVED.');
        $this->command->info('');
        $this->command->info('▶️  Proceeding with refresh...');
        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════════════════════');
        $this->command->info('   STEP 1: DELETING EXISTING OJT STUDENTS');
        $this->command->info('═══════════════════════════════════════════════════════════');
        $this->command->info('');
        
        // Step 1: Delete all OJT students
        $this->call(DeleteAllOjtStudents::class);
        
        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════════════════════');
        $this->command->info('   STEP 2: CREATING LARGE DATASET (100 STUDENTS)');
        $this->command->info('═══════════════════════════════════════════════════════════');
        $this->command->info('');
        
        // Step 2: Create large dataset with 100 students, tasks, and offices
        $this->call(CreateLargeDatasetSeeder::class);
        
        $this->command->info('');
        $this->command->info('═══════════════════════════════════════════════════════════');
        $this->command->info('   ✅ OJT STUDENT REFRESH COMPLETED SUCCESSFULLY!');
        $this->command->info('═══════════════════════════════════════════════════════════');
        $this->command->info('');
        $this->command->info('📝 Next Steps:');
        $this->command->info('   1. Test login with new student accounts');
        $this->command->info('   2. Verify student data in dashboard');
        $this->command->info('   3. Check supervisor/coordinator can see students');
        $this->command->info('   4. Test attendance and task features');
        $this->command->info('');
    }
}
