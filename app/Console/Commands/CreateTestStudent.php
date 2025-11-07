<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;

class CreateTestStudent extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'student:create-test {--fname=Juan} {--lname=DelaCruz}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test student with default login credentials';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $fname = $this->option('fname');
        $lname = $this->option('lname');
        
        $this->info("Creating test student: {$fname} {$lname}");

        // Get or create student role
        $studentRole = Role::firstOrCreate(
            ['slug' => 'ojt_student'],
            [
                'name' => 'OJT Student',
                'hierarchy_level' => 1,
                'permissions' => json_encode([
                    'view_own_profile',
                    'update_own_profile',
                    'view_own_tasks',
                    'update_own_tasks',
                    'view_own_attendance',
                    'record_attendance'
                ])
            ]
        );

        // Generate unique student ID
        $studentId = date('Y') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        while (PersonalInformation::where('student_id', $studentId)->exists()) {
            $studentId = date('Y') . '-' . str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        }

        // Create personal information
        $nextPerId = (int) (PersonalInformation::max('per_id') ?? 0) + 1;
        $personal = PersonalInformation::create([
            'per_id' => $nextPerId,
            'student_id' => $studentId,
            'fname' => $fname,
            'lname' => $lname,
            'age' => 21,
            'date_of_birth' => '2003-01-01',
            'gender' => 'Male',
            'address' => 'Test Address',
            'contact_number' => '09123456789',
            'email' => strtolower($fname) . '@test.com',
            'username' => strtolower($fname), // Will be updated by createStudentUserAccount
            'password' => 'temporary', // Will be replaced by user account
            'person_contact' => 'Test Parent',
            'person_contact_number' => '09987654321',
        ]);

        // Create school information
        $nextSchoolId = (int) (SchoolInformation::max('school_id') ?? 0) + 1;
        $school = SchoolInformation::create([
            'school_id' => $nextSchoolId,
            'student_id' => $studentId,
            'school_name' => 'Test University',
            'department' => 'College of Computer Studies',
            'course' => 'Bachelor of Science in Information Technology',
            'year_level' => '4th Year',
            'semester' => '1st Semester',
            'section' => 'A',
            'student_type' => 'Regular',
            'academic_year' => '2024-2025',
            'per_id' => $nextPerId,
        ]);

        // Create OJT information
        $nextOjtId = (int) (OjtInfomation::max('ojt_id') ?? 0) + 1;
        $ojt = OjtInfomation::create([
            'ojt_id' => $nextOjtId,
            'student_id' => $studentId,
            'assigned_office' => 'IT Department',
            'required_ojt_hours' => 240,
            'hours_rendered' => 0,
            'ojt_start_date' => now()->format('Y-m-d'),
            'ojt_end_date' => now()->addMonths(3)->format('Y-m-d'),
            'supervisor_fname' => 'Test Supervisor',
            'coordinator_fname' => 'Test Coordinator',
            'coordinator_contact_number' => '09111222333',
            'skills_specialization' => 'Web Development',
            'ojt_status' => 'Ongoing',
            'remarks' => 'Test student for password change functionality',
            'register_at' => now(),
            'school_id' => $nextSchoolId,
        ]);

        // Generate username from first name and last name
        $username = $fname . ' ' . $lname;
        
        // Create user account with default credentials
        $user = User::create([
            'name' => $username,
            'email' => strtolower($fname) . '@test.com',
            'password' => bcrypt('12345678'), // Default password
            'role_id' => $studentRole->id,
            'is_active' => true,
            'must_change_password' => true,
            'is_default_password' => true,
        ]);

        // Update personal information with the generated username
        $personal->update(['username' => $username]);

        $this->info("✅ Test student created successfully!");
        $this->info("📋 Student Details:");
        $this->info("   Student ID: {$studentId}");
        $this->info("   Name: {$fname} {$lname}");
        $this->info("   Username: {$username}");
        $this->info("   Password: 12345678 (default)");
        $this->info("   Email: " . strtolower($fname) . '@test.com');
        $this->info("");
        $this->info("🔐 Login Instructions:");
        $this->info("   1. Go to the login page");
        $this->info("   2. Use username: {$username}");
        $this->info("   3. Use password: 12345678");
        $this->info("   4. You will be redirected to change your password");
        
        return 0;
    }
}