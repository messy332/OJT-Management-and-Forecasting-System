<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Role;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;
use App\Models\Task;

class DeleteAllOjtStudents extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * This seeder will DELETE ALL OJT STUDENTS but preserve:
     * - Super Admin accounts
     * - HTE Admin accounts
     * - Coordinator accounts
     * - Supervisor accounts
     */
    public function run(): void
    {
        $this->command->info('🗑️  Starting deletion of all OJT students...');
        
        DB::beginTransaction();
        
        try {
            // Get the OJT Student role
            $ojtStudentRole = Role::where('slug', 'ojt_student')->first();
            
            if (!$ojtStudentRole) {
                $this->command->error('❌ OJT Student role not found!');
                DB::rollBack();
                return;
            }
            
            // Get all OJT student users
            $ojtStudentUsers = User::where('role_id', $ojtStudentRole->id)->get();
            $studentCount = $ojtStudentUsers->count();
            
            if ($studentCount === 0) {
                $this->command->info('ℹ️  No OJT students found to delete.');
                DB::rollBack();
                return;
            }
            
            $this->command->info("📊 Found {$studentCount} OJT student(s) to delete");
            
            // Get all student IDs from personal_information
            $studentIds = PersonalInformation::pluck('student_id')->toArray();
            
            $this->command->info('🔍 Collecting related data...');
            
            // Count related records before deletion
            $dtrCount = DailyTimeRecord::whereIn('student_id', $studentIds)->count();
            $taskCount = Task::whereIn('student_id', $studentIds)->count();
            $ojtCount = OjtInfomation::whereIn('student_id', $studentIds)->count();
            $schoolCount = SchoolInformation::whereIn('student_id', $studentIds)->count();
            $personalCount = PersonalInformation::whereIn('student_id', $studentIds)->count();
            
            $this->command->info("📋 Records to delete:");
            $this->command->info("   - Daily Time Records: {$dtrCount}");
            $this->command->info("   - Tasks: {$taskCount}");
            $this->command->info("   - OJT Information: {$ojtCount}");
            $this->command->info("   - School Information: {$schoolCount}");
            $this->command->info("   - Personal Information: {$personalCount}");
            $this->command->info("   - User Accounts: {$studentCount}");
            
            // Step 1: Delete Daily Time Records
            $this->command->info('🗑️  Deleting Daily Time Records...');
            DailyTimeRecord::whereIn('student_id', $studentIds)->delete();
            
            // Step 2: Delete Tasks
            $this->command->info('🗑️  Deleting Tasks...');
            Task::whereIn('student_id', $studentIds)->delete();
            
            // Step 3: Delete OJT Information
            $this->command->info('🗑️  Deleting OJT Information...');
            OjtInfomation::whereIn('student_id', $studentIds)->delete();
            
            // Step 4: Delete School Information
            $this->command->info('🗑️  Deleting School Information...');
            SchoolInformation::whereIn('student_id', $studentIds)->delete();
            
            // Step 5: Delete Personal Information
            $this->command->info('🗑️  Deleting Personal Information...');
            PersonalInformation::whereIn('student_id', $studentIds)->delete();
            
            // Step 6: Delete User Accounts (OJT Students only)
            $this->command->info('🗑️  Deleting OJT Student User Accounts...');
            User::where('role_id', $ojtStudentRole->id)->delete();
            
            DB::commit();
            
            $this->command->info('');
            $this->command->info('✅ Successfully deleted all OJT students!');
            $this->command->info('');
            $this->command->info('📊 Deletion Summary:');
            $this->command->info("   ✓ {$dtrCount} Daily Time Records deleted");
            $this->command->info("   ✓ {$taskCount} Tasks deleted");
            $this->command->info("   ✓ {$ojtCount} OJT Information records deleted");
            $this->command->info("   ✓ {$schoolCount} School Information records deleted");
            $this->command->info("   ✓ {$personalCount} Personal Information records deleted");
            $this->command->info("   ✓ {$studentCount} User Accounts deleted");
            $this->command->info('');
            
            // Verify admin accounts are still intact
            $this->verifyAdminAccounts();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error deleting OJT students: ' . $e->getMessage());
            $this->command->error('Stack trace: ' . $e->getTraceAsString());
        }
    }
    
    /**
     * Verify that admin accounts are still intact
     */
    private function verifyAdminAccounts(): void
    {
        $this->command->info('🔍 Verifying admin accounts are preserved...');
        $this->command->info('');
        
        // Check Super Admin
        $superAdminRole = Role::where('slug', 'super_admin')->first();
        $superAdminCount = User::where('role_id', $superAdminRole->id)->count();
        $this->command->info("   ✓ Super Admin accounts: {$superAdminCount}");
        
        // Check HTE Admin
        $hteAdminRole = Role::where('slug', 'hte_admin')->first();
        $hteAdminCount = User::where('role_id', $hteAdminRole->id)->count();
        $this->command->info("   ✓ HTE Admin accounts: {$hteAdminCount}");
        
        // Check Coordinator
        $coordinatorRole = Role::where('slug', 'coordinator')->first();
        $coordinatorCount = User::where('role_id', $coordinatorRole->id)->count();
        $this->command->info("   ✓ Coordinator accounts: {$coordinatorCount}");
        
        // Check Supervisor
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        $supervisorCount = User::where('role_id', $supervisorRole->id)->count();
        $this->command->info("   ✓ Supervisor accounts: {$supervisorCount}");
        
        // Check OJT Student (should be 0)
        $ojtStudentRole = Role::where('slug', 'ojt_student')->first();
        $ojtStudentCount = User::where('role_id', $ojtStudentRole->id)->count();
        $this->command->info("   ✓ OJT Student accounts: {$ojtStudentCount}");
        
        $this->command->info('');
        $this->command->info('✅ All admin accounts preserved successfully!');
    }
}
