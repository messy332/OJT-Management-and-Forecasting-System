<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use Carbon\Carbon;

class RecreateOjtStudents extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * This seeder will create fresh OJT students with proper relationships
     */
    public function run(): void
    {
        $this->command->info('🎓 Starting creation of OJT students...');
        
        DB::beginTransaction();
        
        try {
            // Get roles
            $ojtStudentRole = Role::where('slug', 'ojt_student')->first();
            $supervisorRole = Role::where('slug', 'supervisor')->first();
            $coordinatorRole = Role::where('slug', 'coordinator')->first();
            $hteAdminRole = Role::where('slug', 'hte_admin')->first();
            
            if (!$ojtStudentRole) {
                $this->command->error('❌ OJT Student role not found!');
                DB::rollBack();
                return;
            }
            
            // Get existing admin users
            $supervisors = User::where('role_id', $supervisorRole->id)->get();
            $coordinators = User::where('role_id', $coordinatorRole->id)->get();
            $hteAdmins = User::where('role_id', $hteAdminRole->id)->get();
            
            $this->command->info("📊 Found {$supervisors->count()} Supervisor(s)");
            $this->command->info("📊 Found {$coordinators->count()} Coordinator(s)");
            $this->command->info("📊 Found {$hteAdmins->count()} HTE Admin(s)");
            $this->command->info('');
            
            // Define student data
            $students = [
                [
                    'student_id' => '2021-0001',
                    'fname' => 'Juan',
                    'lname' => 'Dela Cruz',
                    'email' => 'juan.delacruz@gmail.com',
                    'gender' => 'Male',
                    'age' => 21,
                    'date_of_birth' => '2003-05-15',
                    'contact_number' => '09171234567',
                    'address' => '123 Main St, Manila',
                    'person_contact' => 'Maria Dela Cruz',
                    'person_contact_number' => '09181234567',
                    'course' => 'Bachelor of Science in Information Technology',
                    'department' => 'College of Computer Studies',
                    'year_level' => '4th Year',
                    'semester' => '2nd Sem',
                    'section' => 'BSIT-4A',
                    'assigned_office' => 'IT Department',
                    'skills_specialization' => 'Web Development, Database Management',
                    'ojt_status' => 'Ongoing',
                ],
                [
                    'student_id' => '2021-0002',
                    'fname' => 'Maria',
                    'lname' => 'Santos',
                    'email' => 'maria.santos@gmail.com',
                    'gender' => 'Female',
                    'age' => 20,
                    'date_of_birth' => '2004-08-22',
                    'contact_number' => '09172345678',
                    'address' => '456 Oak Ave, Quezon City',
                    'person_contact' => 'Jose Santos',
                    'person_contact_number' => '09182345678',
                    'course' => 'Bachelor of Science in Computer Science',
                    'department' => 'College of Computer Studies',
                    'year_level' => '4th Year',
                    'semester' => '2nd Sem',
                    'section' => 'BSCS-4A',
                    'assigned_office' => 'Software Development',
                    'skills_specialization' => 'Mobile App Development, UI/UX Design',
                    'ojt_status' => 'Ongoing',
                ],
                [
                    'student_id' => '2021-0003',
                    'fname' => 'Pedro',
                    'lname' => 'Reyes',
                    'email' => 'pedro.reyes@gmail.com',
                    'gender' => 'Male',
                    'age' => 22,
                    'date_of_birth' => '2002-12-10',
                    'contact_number' => '09173456789',
                    'address' => '789 Pine Rd, Makati',
                    'person_contact' => 'Ana Reyes',
                    'person_contact_number' => '09183456789',
                    'course' => 'Bachelor of Science in Information Systems',
                    'department' => 'College of Computer Studies',
                    'year_level' => '4th Year',
                    'semester' => '2nd Sem',
                    'section' => 'BSIS-4A',
                    'assigned_office' => 'Network Administration',
                    'skills_specialization' => 'Network Security, System Administration',
                    'ojt_status' => 'Ongoing',
                ],
                [
                    'student_id' => '2021-0004',
                    'fname' => 'Ana',
                    'lname' => 'Garcia',
                    'email' => 'ana.garcia@gmail.com',
                    'gender' => 'Female',
                    'age' => 21,
                    'date_of_birth' => '2003-03-18',
                    'contact_number' => '09174567890',
                    'address' => '321 Elm St, Pasig',
                    'person_contact' => 'Carlos Garcia',
                    'person_contact_number' => '09184567890',
                    'course' => 'Bachelor of Science in Information Technology',
                    'department' => 'College of Computer Studies',
                    'year_level' => '4th Year',
                    'semester' => '2nd Sem',
                    'section' => 'BSIT-4B',
                    'assigned_office' => 'IT Support',
                    'skills_specialization' => 'Technical Support, Hardware Maintenance',
                    'ojt_status' => 'Pending',
                ],
                [
                    'student_id' => '2021-0005',
                    'fname' => 'Carlos',
                    'lname' => 'Mendoza',
                    'email' => 'carlos.mendoza@gmail.com',
                    'gender' => 'Male',
                    'age' => 20,
                    'date_of_birth' => '2004-07-25',
                    'contact_number' => '09175678901',
                    'address' => '654 Maple Dr, Taguig',
                    'person_contact' => 'Rosa Mendoza',
                    'person_contact_number' => '09185678901',
                    'course' => 'Bachelor of Science in Computer Science',
                    'department' => 'College of Computer Studies',
                    'year_level' => '4th Year',
                    'semester' => '2nd Sem',
                    'section' => 'BSCS-4B',
                    'assigned_office' => 'Data Analytics',
                    'skills_specialization' => 'Data Analysis, Machine Learning',
                    'ojt_status' => 'Ongoing',
                ],
            ];
            
            $this->command->info('👥 Creating OJT students...');
            $this->command->info('');
            
            $createdCount = 0;
            
            foreach ($students as $index => $studentData) {
                // Get next IDs
                $nextPerId = ((int) PersonalInformation::max('per_id') ?? 0) + 1;
                $nextSchoolId = ((int) SchoolInformation::max('school_id') ?? 0) + 1;
                $nextOjtId = ((int) OjtInfomation::max('ojt_id') ?? 0) + 1;
                
                // Assign to existing admins (round-robin)
                $supervisor = $supervisors->isNotEmpty() ? $supervisors[$index % $supervisors->count()] : null;
                $coordinator = $coordinators->isNotEmpty() ? $coordinators[$index % $coordinators->count()] : null;
                $hteAdmin = $hteAdmins->isNotEmpty() ? $hteAdmins[$index % $hteAdmins->count()] : null;
                
                // Create Personal Information
                // Username format: fname+lname (no spaces, no dots)
                $username = strtolower($studentData['fname']) . strtolower($studentData['lname']);
                
                $personal = PersonalInformation::create([
                    'per_id' => $nextPerId,
                    'student_id' => $studentData['student_id'],
                    'fname' => $studentData['fname'],
                    'lname' => $studentData['lname'],
                    'email' => $studentData['email'],
                    'gender' => $studentData['gender'],
                    'age' => $studentData['age'],
                    'date_of_birth' => $studentData['date_of_birth'],
                    'contact_number' => $studentData['contact_number'],
                    'address' => $studentData['address'],
                    'person_contact' => $studentData['person_contact'],
                    'person_contact_number' => $studentData['person_contact_number'],
                    'username' => $username,
                    'password' => '', // Empty - password is stored in users table
                ]);
                
                // Create School Information
                $school = SchoolInformation::create([
                    'school_id' => $nextSchoolId,
                    'student_id' => $studentData['student_id'],
                    'per_id' => $nextPerId,
                    'school_name' => 'Philippine State University',
                    'department' => $studentData['department'],
                    'course' => $studentData['course'],
                    'year_level' => $studentData['year_level'],
                    'semester' => $studentData['semester'],
                    'section' => $studentData['section'],
                    'student_type' => 'Regular',
                    'academic_year' => '2024-2025',
                ]);
                
                // Create OJT Information
                $ojt = OjtInfomation::create([
                    'ojt_id' => $nextOjtId,
                    'student_id' => $studentData['student_id'],
                    'school_id' => $nextSchoolId,
                    'assigned_office' => $studentData['assigned_office'],
                    'hte_name' => $hteAdmin ? $hteAdmin->name : 'HTE Office',
                    'hte_admin_fname' => $hteAdmin ? $hteAdmin->name : 'HTE Admin',
                    'company_institution' => $supervisor ? $supervisor->name : 'To be assigned by HTE Admin',
                    'coordinator_fname' => $coordinator ? $coordinator->name : 'To be assigned',
                    'coordinator_contact_number' => $coordinator ? ($coordinator->email ?? '') : '',
                    'skills_specialization' => $studentData['skills_specialization'],
                    'ojt_status' => $studentData['ojt_status'],
                    'required_ojt_hours' => 486,
                    'hours_rendered' => 0,
                    'ojt_start_date' => Carbon::now()->subDays(30),
                    'ojt_end_date' => Carbon::now()->addMonths(3),
                    'register_at' => Carbon::now(),
                ]);
                
                // Create User Account
                // Default password: 12345678
                $user = User::create([
                    'name' => $studentData['fname'] . ' ' . $studentData['lname'],
                    'email' => $studentData['email'],
                    'password' => Hash::make('12345678'),
                    'role_id' => $ojtStudentRole->id,
                    'is_active' => true,
                    'email_verified_at' => now(),
                    'must_change_password' => true,
                    'created_by_hte_admin_id' => $hteAdmin ? $hteAdmin->id : null,
                ]);
                
                $createdCount++;
                
                $this->command->info("   ✓ Created: {$studentData['fname']} {$studentData['lname']} ({$studentData['student_id']})");
                $this->command->info("      - Supervisor: " . ($supervisor ? $supervisor->name : 'Not assigned'));
                $this->command->info("      - Coordinator: " . ($coordinator ? $coordinator->name : 'Not assigned'));
                $this->command->info("      - HTE Admin: " . ($hteAdmin ? $hteAdmin->name : 'Not assigned'));
                $this->command->info('');
            }
            
            DB::commit();
            
            $this->command->info('');
            $this->command->info("✅ Successfully created {$createdCount} OJT student(s)!");
            $this->command->info('');
            $this->command->info('📋 Default Credentials Format:');
            $this->command->info('   Username: [fname][lname] (e.g., juandelacruz)');
            $this->command->info('   Email: [student email from above]');
            $this->command->info('   Password: 12345678');
            $this->command->info('   Note: Students must change password on first login');
            $this->command->info('');
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error creating OJT students: ' . $e->getMessage());
            $this->command->error('Stack trace: ' . $e->getTraceAsString());
        }
    }
}
