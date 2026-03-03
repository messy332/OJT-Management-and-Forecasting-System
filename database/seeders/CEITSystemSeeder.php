<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Office;
use App\Models\PersonalInformation;
use App\Models\SchoolInformation;
use App\Models\OjtInfomation;
use App\Models\DailyTimeRecord;
use Carbon\Carbon;

class CEITSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting CEIT System Seeder...');

        // Create roles if they don't exist
        $this->createRoles();
        
        // Create CEIT-aligned offices
        $offices = $this->createOffices();
        
        // Create supervisors for each office
        $supervisors = $this->createSupervisors($offices);
        
        // Create coordinator
        $coordinator = $this->createCoordinator();
        
        // Create CEIT students
        $students = $this->createCEITStudents($offices, $supervisors, $coordinator);
        
        // Generate DTR data for students
        $this->generateDTRData($students);
        
        $this->command->info('✅ CEIT System Seeder completed successfully!');
        $this->command->info('📊 Summary:');
        $this->command->info("   - Offices: " . count($offices));
        $this->command->info("   - Supervisors: " . count($supervisors));
        $this->command->info("   - Students: " . count($students));
        $this->command->info("   - DTR Records: Generated for 2 weeks per student");
    }

    private function createRoles()
    {
        $roles = [
            ['name' => 'Super Admin', 'slug' => 'super_admin', 'hierarchy_level' => 4],
            ['name' => 'Coordinator', 'slug' => 'coordinator', 'hierarchy_level' => 3],
            ['name' => 'Supervisor', 'slug' => 'supervisor', 'hierarchy_level' => 2],
            ['name' => 'OJT Student', 'slug' => 'ojt_student', 'hierarchy_level' => 1],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(
                ['slug' => $roleData['slug']],
                [
                    'name' => $roleData['name'],
                    'hierarchy_level' => $roleData['hierarchy_level'],
                    'permissions' => json_encode($this->getPermissionsForRole($roleData['slug']))
                ]
            );
        }
    }

    private function getPermissionsForRole($slug)
    {
        $permissions = [
            'super_admin' => ['*'], // All permissions
            'coordinator' => ['manage_supervisors', 'view_all_students', 'generate_reports'],
            'supervisor' => ['manage_students', 'approve_attendance', 'create_evaluations'],
            'ojt_student' => ['view_own_profile', 'update_own_profile', 'record_attendance', 'view_own_tasks']
        ];

        return $permissions[$slug] ?? [];
    }

    private function createOffices()
    {
        $ceitOffices = [
            [
                'name' => 'IT Department',
                'description' => 'Information Technology Department - Software Development, Database Management, Network Administration. Skills: Programming, Database Design, System Analysis, Web Development. Aligned with BS Information Technology.',
                'capacity' => 15,
                'address' => 'CEIT Building, Room 201',
                'contact_number' => '09123456701',
                'email' => 'it.dept@ceit.edu',
                'status' => 'active'
            ],
            [
                'name' => 'Computer Engineering Lab',
                'description' => 'Computer Engineering Laboratory - Hardware Design, Embedded Systems, Digital Systems. Skills: Circuit Design, Microprocessor Programming, Hardware Testing, PCB Design. Aligned with BS Computer Engineering.',
                'capacity' => 10,
                'address' => 'CEIT Building, Room 301',
                'contact_number' => '09123456702',
                'email' => 'compeng.lab@ceit.edu',
                'status' => 'active'
            ],
            [
                'name' => 'Electrical Engineering Office',
                'description' => 'Electrical Engineering Department - Power Systems, Control Systems, Electronics. Skills: Circuit Analysis, Power Systems, Control Theory, Electronics Design. Aligned with BS Electrical Engineering.',
                'capacity' => 12,
                'address' => 'CEIT Building, Room 401',
                'contact_number' => '09123456703',
                'email' => 'ee.office@ceit.edu',
                'status' => 'active'
            ],
            [
                'name' => 'Network Operations Center',
                'description' => 'NOC - Network Monitoring, Infrastructure Management, Cybersecurity. Skills: Network Administration, Cybersecurity, Server Management, Monitoring Tools. Aligned with BS Information Technology, BS Computer Engineering.',
                'capacity' => 8,
                'address' => 'CEIT Building, Room 101',
                'contact_number' => '09123456704',
                'email' => 'noc@ceit.edu',
                'status' => 'active'
            ],
            [
                'name' => 'Research and Development',
                'description' => 'R&D Department - Innovation Projects, Technology Research, Prototyping. Skills: Research Methodology, Innovation, Technical Writing, Project Management. Aligned with All CEIT Programs.',
                'capacity' => 6,
                'address' => 'CEIT Building, Room 501',
                'contact_number' => '09123456705',
                'email' => 'rnd@ceit.edu',
                'status' => 'active'
            ],
            [
                'name' => 'Quality Assurance Lab',
                'description' => 'QA Laboratory - Software Testing, Hardware Validation, Quality Control. Skills: Testing Methodologies, Quality Control, Documentation, Problem Solving. Aligned with BS Information Technology, BS Computer Engineering.',
                'capacity' => 10,
                'address' => 'CEIT Building, Room 601',
                'contact_number' => '09123456706',
                'email' => 'qa.lab@ceit.edu',
                'status' => 'active'
            ]
        ];

        $offices = [];
        foreach ($ceitOffices as $officeData) {
            $office = Office::firstOrCreate(
                ['name' => $officeData['name']],
                $officeData
            );
            $offices[] = $office;
        }

        return $offices;
    }

    private function createSupervisors($offices)
    {
        $supervisorRole = Role::where('slug', 'supervisor')->first();
        $supervisors = [];

        $supervisorData = [
            ['name' => 'engr_martinez', 'full_name' => 'Engr. Maria Martinez', 'email' => 'maria.martinez@ceit.edu', 'office' => 'IT Department'],
            ['name' => 'engr_santos', 'full_name' => 'Engr. Juan Santos', 'email' => 'juan.santos@ceit.edu', 'office' => 'Computer Engineering Lab'],
            ['name' => 'engr_reyes', 'full_name' => 'Engr. Ana Reyes', 'email' => 'ana.reyes@ceit.edu', 'office' => 'Electrical Engineering Office'],
            ['name' => 'engr_garcia', 'full_name' => 'Engr. Carlos Garcia', 'email' => 'carlos.garcia@ceit.edu', 'office' => 'Network Operations Center'],
            ['name' => 'dr_lopez', 'full_name' => 'Dr. Sofia Lopez', 'email' => 'sofia.lopez@ceit.edu', 'office' => 'Research and Development'],
            ['name' => 'engr_cruz', 'full_name' => 'Engr. Miguel Cruz', 'email' => 'miguel.cruz@ceit.edu', 'office' => 'Quality Assurance Lab'],
        ];

        foreach ($supervisorData as $data) {
            $supervisor = User::firstOrCreate(
                ['name' => $data['name']],
                [
                    'email' => $data['email'],
                    'password' => bcrypt('supervisor123'),
                    'role_id' => $supervisorRole->id,
                    'is_active' => true,
                    'must_change_password' => false,
                    'is_default_password' => false,
                    'password_changed_at' => now(),
                ]
            );
            
            $supervisors[$data['office']] = [
                'user' => $supervisor,
                'full_name' => $data['full_name']
            ];
        }

        return $supervisors;
    }

    private function createCoordinator()
    {
        $coordinatorRole = Role::where('slug', 'coordinator')->first();
        
        return User::firstOrCreate(
            ['name' => 'coord_deleon'],
            [
                'email' => 'coordinator@ceit.edu',
                'password' => bcrypt('coordinator123'),
                'role_id' => $coordinatorRole->id,
                'is_active' => true,
                'must_change_password' => false,
                'is_default_password' => false,
                'password_changed_at' => now(),
            ]
        );
    }

    private function createCEITStudents($offices, $supervisors, $coordinator)
    {
        $studentRole = Role::where('slug', 'ojt_student')->first();
        $students = [];

        $ceitPrograms = [
            'BS Information Technology',
            'BS Computer Engineering', 
            'BS Electrical Engineering'
        ];

        $studentData = [
            // IT Students
            ['fname' => 'John', 'lname' => 'Dela Cruz', 'course' => 'BS Information Technology', 'office' => 'IT Department'],
            ['fname' => 'Maria', 'lname' => 'Santos', 'course' => 'BS Information Technology', 'office' => 'IT Department'],
            ['fname' => 'Jose', 'lname' => 'Reyes', 'course' => 'BS Information Technology', 'office' => 'Network Operations Center'],
            ['fname' => 'Anna', 'lname' => 'Garcia', 'course' => 'BS Information Technology', 'office' => 'Quality Assurance Lab'],
            
            // Computer Engineering Students
            ['fname' => 'Mark', 'lname' => 'Lopez', 'course' => 'BS Computer Engineering', 'office' => 'Computer Engineering Lab'],
            ['fname' => 'Sarah', 'lname' => 'Cruz', 'course' => 'BS Computer Engineering', 'office' => 'Computer Engineering Lab'],
            ['fname' => 'David', 'lname' => 'Morales', 'course' => 'BS Computer Engineering', 'office' => 'Network Operations Center'],
            
            // Electrical Engineering Students
            ['fname' => 'Lisa', 'lname' => 'Fernandez', 'course' => 'BS Electrical Engineering', 'office' => 'Electrical Engineering Office'],
            ['fname' => 'Robert', 'lname' => 'Villanueva', 'course' => 'BS Electrical Engineering', 'office' => 'Electrical Engineering Office'],
            
            // Research Students (Mixed Programs)
            ['fname' => 'Grace', 'lname' => 'Mendoza', 'course' => 'BS Information Technology', 'office' => 'Research and Development'],
            ['fname' => 'Kevin', 'lname' => 'Torres', 'course' => 'BS Computer Engineering', 'office' => 'Research and Development'],
        ];

        foreach ($studentData as $index => $data) {
            $studentId = '2024-' . str_pad($index + 1001, 4, '0', STR_PAD_LEFT);
            $username = $data['fname'] . ' ' . $data['lname'];
            $email = strtolower($data['fname']) . '.' . strtolower($data['lname']) . '@student.ceit.edu';
            
            // Create user account
            $user = User::firstOrCreate(
                ['name' => $username],
                [
                    'email' => $email,
                    'password' => bcrypt('12345678'),
                    'role_id' => $studentRole->id,
                    'is_active' => true,
                    'must_change_password' => true,
                    'is_default_password' => true,
                ]
            );

            // Create personal information
            $personal = PersonalInformation::where('student_id', $studentId)->first();
            if (!$personal) {
                $nextPerId = (int) (PersonalInformation::max('per_id') ?? 0) + 1;
                $personal = PersonalInformation::create([
                    'per_id' => $nextPerId,
                    'fname' => $data['fname'],
                    'lname' => $data['lname'],
                    'age' => rand(20, 23),
                    'date_of_birth' => Carbon::now()->subYears(rand(20, 23))->format('Y-m-d'),
                    'gender' => rand(0, 1) ? 'Male' : 'Female',
                    'address' => 'Sample Address, City',
                    'contact_number' => '09' . rand(100000000, 999999999),
                    'email' => $email,
                    'username' => $username,
                    'password' => '12345678',
                    'person_contact' => 'Parent/Guardian',
                    'person_contact_number' => '09' . rand(100000000, 999999999),
                ]);
            } else {
                $nextPerId = $personal->per_id;
            }

            // Create school information
            $school = SchoolInformation::where('per_id', $nextPerId)->first();
            if (!$school) {
                $nextSchoolId = (int) (SchoolInformation::max('school_id') ?? 0) + 1;
                $school = SchoolInformation::create([
                    'school_id' => $nextSchoolId,
                    'student_id' => $studentId,
                    'school_name' => 'College of Engineering and Information Technology',
                    'department' => 'CEIT',
                    'course' => $data['course'],
                    'year_level' => '4th Year',
                    'semester' => '1st Semester',
                    'section' => chr(65 + rand(0, 2)), // A, B, or C
                    'student_type' => 'Regular',
                    'academic_year' => '2024-2025',
                ]);
            } else {
                $nextSchoolId = $school->school_id;
            }

            // Create OJT information
            $ojt = OjtInfomation::where('student_id', $studentId)->first();
            if (!$ojt) {
                $nextOjtId = (int) (OjtInfomation::max('ojt_id') ?? 0) + 1;
                $supervisorInfo = $supervisors[$data['office']];
                
                $ojt = OjtInfomation::create([
                    'ojt_id' => $nextOjtId,
                    'assigned_office' => $data['office'],
                    'required_ojt_hours' => 486,
                    'hours_rendered' => rand(100, 300),
                    'ojt_start_date' => Carbon::now()->subWeeks(4)->format('Y-m-d'),
                    'ojt_end_date' => Carbon::now()->addWeeks(8)->format('Y-m-d'),
                    'company_institution' => $supervisorInfo['full_name'],
                    'coordinator_fname' => 'Prof. Elena De Leon',
                    'coordinator_contact_number' => '09123456789',
                    'skills_specialization' => $this->getSkillsForCourse($data['course']),
                    'ojt_status' => 'Ongoing',
                    'remarks' => 'CEIT Program - ' . $data['course'],
                    'register_at' => now(),
                    'school_id' => $nextSchoolId,
                ]);
            }

            $students[] = [
                'personal' => $personal,
                'school' => $school,
                'ojt' => $ojt,
                'user' => $user
            ];
        }

        return $students;
    }

    private function getSkillsForCourse($course)
    {
        $skills = [
            'BS Information Technology' => 'Web Development, Database Management, System Analysis, Programming',
            'BS Computer Engineering' => 'Hardware Design, Embedded Systems, Digital Circuits, Microprocessors',
            'BS Electrical Engineering' => 'Circuit Design, Power Systems, Control Systems, Electronics'
        ];

        return $skills[$course] ?? 'General Engineering Skills';
    }

    private function generateDTRData($students)
    {
        $this->command->info('📅 Generating DTR data for students...');
        
        foreach ($students as $studentData) {
            $student = $studentData['personal'];
            $ojt = $studentData['ojt'];
            
            // Generate 2 weeks of DTR data
            $startDate = Carbon::now()->subWeeks(2)->startOfWeek();
            
            for ($week = 0; $week < 2; $week++) {
                for ($day = 0; $day < 5; $day++) { // Monday to Friday
                    $date = $startDate->copy()->addWeeks($week)->addDays($day);
                    
                    // Skip weekends
                    if ($date->isWeekend()) continue;
                    
                    // Random attendance pattern (90% present, 5% late, 5% absent)
                    $rand = rand(1, 100);
                    $dailyStatus = 'Present';
                    $amStatus = 'Present';
                    $pmStatus = 'Present';
                    $amTimeIn = '08:00:00';
                    $amTimeOut = '12:00:00';
                    $pmTimeIn = '13:00:00';
                    $pmTimeOut = '17:00:00';
                    $totalHours = 8;
                    $remarks = null;
                    
                    if ($rand <= 5) {
                        $dailyStatus = 'Absent';
                        $amStatus = 'Absent';
                        $pmStatus = 'Absent';
                        $amTimeIn = null;
                        $amTimeOut = null;
                        $pmTimeIn = null;
                        $pmTimeOut = null;
                        $totalHours = 0;
                        $remarks = 'Sick leave';
                    } elseif ($rand <= 10) {
                        $dailyStatus = 'Late';
                        $amStatus = 'Late';
                        $amTimeIn = '08:' . str_pad(rand(15, 45), 2, '0', STR_PAD_LEFT) . ':00';
                        $totalHours = 7.5; // Slightly reduced for late arrival
                        $remarks = 'Traffic delay';
                    }
                    
                    DailyTimeRecord::firstOrCreate(
                        [
                            'student_id' => $student->student_id,
                            'date' => $date->format('Y-m-d')
                        ],
                        [
                            'ojt_id' => $ojt->ojt_id,
                            'am_time_in' => $amTimeIn ? $date->format('Y-m-d') . ' ' . $amTimeIn : null,
                            'am_time_out' => $amTimeOut ? $date->format('Y-m-d') . ' ' . $amTimeOut : null,
                            'pm_time_in' => $pmTimeIn ? $date->format('Y-m-d') . ' ' . $pmTimeIn : null,
                            'pm_time_out' => $pmTimeOut ? $date->format('Y-m-d') . ' ' . $pmTimeOut : null,
                            'am_status' => $amStatus,
                            'pm_status' => $pmStatus,
                            'daily_status' => $dailyStatus,
                            'total_hours' => $totalHours,
                            'remarks' => $remarks,
                            'supervisor_approved' => rand(1, 100) <= 80, // 80% approved
                            'approved_at' => rand(1, 100) <= 80 ? now() : null,
                        ]
                    );
                }
            }
        }
    }
}
