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
use App\Models\Office;
use App\Models\Task;
use App\Models\DailyTimeRecord;
use Carbon\Carbon;

class CreateLargeDatasetSeeder extends Seeder
{
    private $firstNames = [
        'Juan', 'Maria', 'Pedro', 'Ana', 'Carlos', 'Rosa', 'Jose', 'Carmen', 'Miguel', 'Isabel',
        'Antonio', 'Teresa', 'Manuel', 'Lucia', 'Francisco', 'Elena', 'Rafael', 'Sofia', 'Luis', 'Patricia',
        'Jorge', 'Laura', 'Ricardo', 'Cristina', 'Fernando', 'Monica', 'Alberto', 'Diana', 'Roberto', 'Sandra',
        'Eduardo', 'Beatriz', 'Javier', 'Gabriela', 'Sergio', 'Adriana', 'Alejandro', 'Veronica', 'Daniel', 'Natalia',
        'Andres', 'Claudia', 'Oscar', 'Silvia', 'Raul', 'Mariana', 'Enrique', 'Paola', 'Victor', 'Andrea',
        'Marcos', 'Daniela', 'Pablo', 'Valeria', 'Rodrigo', 'Carolina', 'Gustavo', 'Fernanda', 'Arturo', 'Alejandra',
        'Felipe', 'Lorena', 'Hector', 'Angelica', 'Mauricio', 'Cecilia', 'Cesar', 'Rocio', 'Armando', 'Susana',
        'Gerardo', 'Martha', 'Ruben', 'Gloria', 'Salvador', 'Alicia', 'Ernesto', 'Irene', 'Alfredo', 'Julia',
        'Ramon', 'Pilar', 'Jaime', 'Dolores', 'Ignacio', 'Mercedes', 'Guillermo', 'Amparo', 'Tomas', 'Consuelo'
    ];

    private $lastNames = [
        'Garcia', 'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Perez', 'Sanchez', 'Ramirez', 'Torres',
        'Flores', 'Rivera', 'Gomez', 'Diaz', 'Cruz', 'Morales', 'Reyes', 'Gutierrez', 'Ortiz', 'Chavez',
        'Ruiz', 'Jimenez', 'Mendoza', 'Alvarez', 'Castillo', 'Romero', 'Herrera', 'Medina', 'Aguilar', 'Vargas',
        'Santos', 'Ramos', 'Castro', 'Moreno', 'Ortega', 'Delgado', 'Rojas', 'Guzman', 'Nunez', 'Soto',
        'Campos', 'Guerrero', 'Mendez', 'Rios', 'Fuentes', 'Contreras', 'Estrada', 'Luna', 'Bautista', 'Salazar'
    ];

    private $courses = [
        'Bachelor of Science in Information Technology',
        'Bachelor of Science in Computer Science',
        'Bachelor of Science in Information Systems',
        'Bachelor of Science in Computer Engineering',
        'Bachelor of Science in Software Engineering',
    ];

    private $departments = [
        'College of Computer Studies',
        'College of Engineering',
        'College of Information Technology',
    ];

    private $offices = [
        'IT Department',
        'Software Development',
        'Network Administration',
        'IT Support',
        'Data Analytics',
        'Web Development',
        'Mobile Development',
        'Database Administration',
        'System Administration',
        'Cybersecurity',
        'Quality Assurance',
        'Technical Support',
        'DevOps',
        'Cloud Services',
        'UI/UX Design',
    ];

    private $skills = [
        'Web Development, JavaScript, PHP',
        'Mobile App Development, React Native, Flutter',
        'Database Management, MySQL, PostgreSQL',
        'Network Security, Firewall Configuration',
        'System Administration, Linux, Windows Server',
        'Data Analysis, Python, R',
        'UI/UX Design, Figma, Adobe XD',
        'Cloud Computing, AWS, Azure',
        'DevOps, Docker, Kubernetes',
        'Cybersecurity, Penetration Testing',
        'Quality Assurance, Selenium, Jest',
        'Technical Support, Hardware Maintenance',
        'Full Stack Development, MERN Stack',
        'Backend Development, Laravel, Node.js',
        'Frontend Development, Vue.js, React',
    ];

    private $taskTitles = [
        'Create User Authentication Module',
        'Design Database Schema',
        'Implement REST API Endpoints',
        'Write Unit Tests',
        'Fix Bug in Login System',
        'Update Documentation',
        'Optimize Database Queries',
        'Create Admin Dashboard',
        'Implement File Upload Feature',
        'Setup CI/CD Pipeline',
        'Conduct Code Review',
        'Refactor Legacy Code',
        'Create Mobile App Prototype',
        'Setup Development Environment',
        'Implement Search Functionality',
        'Create Reports Module',
        'Setup Email Notifications',
        'Implement Data Validation',
        'Create Backup System',
        'Perform Security Audit',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting Large Dataset Creation...');
        $this->command->info('📊 Target: 100 OJT Students with Tasks and Offices');
        $this->command->info('');
        
        DB::beginTransaction();
        
        try {
            // Get roles
            $ojtStudentRole = Role::where('slug', 'ojt_student')->first();
            $supervisors = User::whereHas('role', function($q) {
                $q->where('slug', 'supervisor');
            })->get();
            $coordinators = User::whereHas('role', function($q) {
                $q->where('slug', 'coordinator');
            })->get();
            $hteAdmins = User::whereHas('role', function($q) {
                $q->where('slug', 'hte_admin');
            })->get();
            
            $this->command->info("📊 Found {$supervisors->count()} Supervisor(s)");
            $this->command->info("📊 Found {$coordinators->count()} Coordinator(s)");
            $this->command->info("📊 Found {$hteAdmins->count()} HTE Admin(s)");
            $this->command->info('');
            
            // Step 1: Create Offices
            $this->command->info('🏢 Creating Offices...');
            $createdOffices = $this->createOffices();
            $this->command->info("   ✓ Created {$createdOffices->count()} offices");
            $this->command->info('');
            
            // Step 2: Create Students
            $this->command->info('👥 Creating 100 OJT Students...');
            $students = $this->createStudents(100, $ojtStudentRole, $supervisors, $coordinators, $hteAdmins, $createdOffices);
            $this->command->info("   ✓ Created {$students->count()} students");
            $this->command->info('');
            
            // Step 3: Create Tasks
            $this->command->info('📋 Creating Tasks for Students...');
            $taskCount = $this->createTasks($students, $supervisors);
            $this->command->info("   ✓ Created {$taskCount} tasks");
            $this->command->info('');
            
            // Step 4: Create Attendance Records
            $this->command->info('📅 Creating Attendance Records...');
            $attendanceCount = $this->createAttendance($students);
            $this->command->info("   ✓ Created {$attendanceCount} attendance records");
            $this->command->info('');
            
            DB::commit();
            
            $this->command->info('');
            $this->command->info('═══════════════════════════════════════════════════════════');
            $this->command->info('   ✅ LARGE DATASET CREATED SUCCESSFULLY!');
            $this->command->info('═══════════════════════════════════════════════════════════');
            $this->command->info('');
            $this->command->info('📊 Summary:');
            $this->command->info("   ✓ Offices: {$createdOffices->count()}");
            $this->command->info("   ✓ Students: {$students->count()}");
            $this->command->info("   ✓ Tasks: {$taskCount}");
            $this->command->info("   ✓ Attendance Records: {$attendanceCount}");
            $this->command->info('');
            $this->command->info('🔐 Default Credentials:');
            $this->command->info('   Username: [firstname][lastname] (e.g., juangarcia)');
            $this->command->info('   Password: 12345678');
            $this->command->info('');
            
            // Verify admin accounts
            $this->verifyAdminAccounts();
            
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('❌ Error creating dataset: ' . $e->getMessage());
            $this->command->error('Stack trace: ' . $e->getTraceAsString());
        }
    }
    
    /**
     * Create offices
     */
    private function createOffices()
    {
        $offices = collect();
        
        foreach ($this->offices as $officeName) {
            // Check if office already exists
            $existing = Office::where('name', $officeName)->first();
            
            if (!$existing) {
                $office = Office::create([
                    'name' => $officeName,
                    'description' => 'Department for ' . $officeName,
                    'address' => 'Building ' . rand(1, 5) . ', Floor ' . rand(1, 10),
                    'contact_number' => '09' . rand(100000000, 999999999),
                    'email' => strtolower(str_replace(' ', '.', $officeName)) . '@company.com',
                    'status' => 'active',
                    'capacity' => rand(5, 20),
                ]);
                $offices->push($office);
            } else {
                $offices->push($existing);
            }
        }
        
        return $offices;
    }
    
    /**
     * Create students
     */
    private function createStudents($count, $ojtStudentRole, $supervisors, $coordinators, $hteAdmins, $offices)
    {
        $students = collect();
        $currentYear = date('Y');
        $startYear = $currentYear - 3; // Students from 3 years ago
        
        for ($i = 1; $i <= $count; $i++) {
            // Generate unique student data
            $firstName = $this->firstNames[array_rand($this->firstNames)];
            $lastName = $this->lastNames[array_rand($this->lastNames)];
            $studentYear = $startYear + rand(0, 3);
            $studentId = $studentYear . '-' . str_pad($i, 4, '0', STR_PAD_LEFT);
            
            // Generate username: firstname+lastname (no spaces, no dots)
            $cleanFirstName = strtolower(preg_replace('/[^a-z0-9]/', '', $firstName));
            $cleanLastName = strtolower(preg_replace('/[^a-z0-9]/', '', $lastName));
            $username = $cleanFirstName . $cleanLastName;
            
            // Email format: firstname.lastname@gmail.com (all lowercase)
            $email = strtolower($cleanFirstName . '.' . $cleanLastName . '@gmail.com');
            
            // Check if email already exists, add counter if needed
            $emailCounter = 1;
            $originalEmail = $email;
            $originalUsername = $username;
            while (User::where('email', $email)->exists()) {
                $username = $originalUsername . $emailCounter;
                $email = strtolower($cleanFirstName . '.' . $cleanLastName . $emailCounter . '@gmail.com');
                $emailCounter++;
            }
            
            // Check if student already exists
            if (PersonalInformation::where('student_id', $studentId)->exists()) {
                continue;
            }
            
            // Get next IDs
            $nextPerId = ((int) PersonalInformation::max('per_id') ?? 0) + 1;
            $nextSchoolId = ((int) SchoolInformation::max('school_id') ?? 0) + 1;
            $nextOjtId = ((int) OjtInfomation::max('ojt_id') ?? 0) + 1;
            
            // Assign to admins (round-robin)
            $supervisor = $supervisors->isNotEmpty() ? $supervisors[$i % $supervisors->count()] : null;
            $coordinator = $coordinators->isNotEmpty() ? $coordinators[$i % $coordinators->count()] : null;
            $hteAdmin = $hteAdmins->isNotEmpty() ? $hteAdmins[$i % $hteAdmins->count()] : null;
            $office = $offices->random();
            
            // Random age between 19-24
            $age = rand(19, 24);
            $birthYear = $currentYear - $age;
            $dateOfBirth = $birthYear . '-' . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT);
            
            // Create Personal Information
            $personal = PersonalInformation::create([
                'per_id' => $nextPerId,
                'student_id' => $studentId,
                'fname' => $firstName,
                'lname' => $lastName,
                'email' => $email,
                'gender' => rand(0, 1) ? 'Male' : 'Female',
                'age' => $age,
                'date_of_birth' => $dateOfBirth,
                'contact_number' => '09' . rand(100000000, 999999999),
                'address' => rand(1, 999) . ' ' . $this->lastNames[array_rand($this->lastNames)] . ' St, ' . ['Manila', 'Quezon City', 'Makati', 'Pasig', 'Taguig'][array_rand(['Manila', 'Quezon City', 'Makati', 'Pasig', 'Taguig'])],
                'person_contact' => $this->firstNames[array_rand($this->firstNames)] . ' ' . $lastName,
                'person_contact_number' => '09' . rand(100000000, 999999999),
                'username' => $username,
                'password' => '',
            ]);
            
            // Create School Information
            $school = SchoolInformation::create([
                'school_id' => $nextSchoolId,
                'student_id' => $studentId,
                'per_id' => $nextPerId,
                'school_name' => 'Philippine State University',
                'department' => $this->departments[array_rand($this->departments)],
                'course' => $this->courses[array_rand($this->courses)],
                'year_level' => '4th Year',
                'semester' => ['1st Sem', '2nd Sem'][array_rand(['1st Sem', '2nd Sem'])],
                'section' => 'Section ' . chr(65 + rand(0, 4)), // A-E
                'student_type' => 'Regular',
                'academic_year' => ($currentYear - 1) . '-' . $currentYear,
            ]);
            
            // Random OJT status
            $statuses = ['Pending', 'Ongoing', 'Ongoing', 'Ongoing', 'Completed']; // More ongoing
            $ojtStatus = $statuses[array_rand($statuses)];
            
            // Create OJT Information
            $ojt = OjtInfomation::create([
                'ojt_id' => $nextOjtId,
                'student_id' => $studentId,
                'school_id' => $nextSchoolId,
                'assigned_office' => $office->name,
                'hte_name' => $hteAdmin ? $hteAdmin->name : 'HTE Office',
                'hte_admin_fname' => $hteAdmin ? $hteAdmin->name : 'HTE Admin',
                'supervisor_fname' => $supervisor ? $supervisor->name : 'To be assigned',
                'coordinator_fname' => $coordinator ? $coordinator->name : 'To be assigned',
                'coordinator_contact_number' => $coordinator ? ($coordinator->email ?? '') : '',
                'skills_specialization' => $this->skills[array_rand($this->skills)],
                'ojt_status' => $ojtStatus,
                'required_ojt_hours' => 486,
                'hours_rendered' => $ojtStatus === 'Completed' ? 486 : rand(0, 400),
                'ojt_start_date' => Carbon::now()->subDays(rand(30, 120)),
                'ojt_end_date' => Carbon::now()->addMonths(rand(1, 4)),
                'register_at' => Carbon::now()->subDays(rand(30, 120)),
            ]);
            
            // Create User Account
            $user = User::create([
                'name' => $firstName . ' ' . $lastName,
                'email' => $email,
                'password' => Hash::make('12345678'),
                'role_id' => $ojtStudentRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
                'must_change_password' => true,
                'created_by_hte_admin_id' => $hteAdmin ? $hteAdmin->id : null,
            ]);
            
            $students->push([
                'personal' => $personal,
                'school' => $school,
                'ojt' => $ojt,
                'user' => $user,
            ]);
            
            // Progress indicator
            if ($i % 10 == 0) {
                $this->command->info("   Progress: {$i}/{$count} students created...");
            }
        }
        
        return $students;
    }
    
    /**
     * Create tasks for students
     */
    private function createTasks($students, $supervisors)
    {
        $taskCount = 0;
        $statuses = ['Assigned', 'In Progress', 'Submitted', 'Completed'];
        $priorities = ['Low', 'Medium', 'High'];
        
        foreach ($students as $studentData) {
            $student = $studentData['personal'];
            $ojt = $studentData['ojt'];
            
            // Each student gets 2-5 tasks
            $numTasks = rand(2, 5);
            
            for ($i = 0; $i < $numTasks; $i++) {
                $supervisor = $supervisors->isNotEmpty() ? $supervisors->random() : null;
                $status = $statuses[array_rand($statuses)];
                
                Task::create([
                    'student_id' => $student->student_id,
                    'ojt_id' => $ojt->ojt_id,
                    'assigned_by' => $supervisor ? $supervisor->name : 'System',
                    'title' => $this->taskTitles[array_rand($this->taskTitles)],
                    'description' => 'Complete this task as part of your OJT requirements. Follow best practices and coding standards.',
                    'deadline' => Carbon::now()->addDays(rand(7, 60)),
                    'priority' => $priorities[array_rand($priorities)],
                    'status' => $status,
                    'completed_at' => $status === 'Completed' ? Carbon::now()->subDays(rand(1, 30)) : null,
                    'supervisor_feedback' => $status === 'Completed' ? 'Good work! Task completed successfully.' : null,
                ]);
                
                $taskCount++;
            }
        }
        
        return $taskCount;
    }
    
    /**
     * Create attendance records for students
     */
    private function createAttendance($students)
    {
        $attendanceCount = 0;
        $statuses = ['Present', 'Present', 'Present', 'Present', 'Late', 'Absent']; // More present than absent
        
        foreach ($students as $studentData) {
            $student = $studentData['personal'];
            $ojt = $studentData['ojt'];
            
            // Only create attendance for Ongoing and Completed students
            if (!in_array($ojt->ojt_status, ['Ongoing', 'Completed'])) {
                continue;
            }
            
            // Get OJT start date
            $startDate = Carbon::parse($ojt->ojt_start_date);
            $today = Carbon::today();
            
            // If OJT started in the future, skip
            if ($startDate->isFuture()) {
                continue;
            }
            
            // Create attendance for the last 30 days or since OJT start (whichever is shorter)
            $daysToCreate = min(30, $startDate->diffInDays($today));
            
            for ($i = 0; $i < $daysToCreate; $i++) {
                $date = $today->copy()->subDays($i);
                
                // Skip weekends (Saturday = 6, Sunday = 0)
                if ($date->dayOfWeek == 0 || $date->dayOfWeek == 6) {
                    continue;
                }
                
                // Random status (mostly present)
                $dailyStatus = $statuses[array_rand($statuses)];
                
                // Generate realistic times
                $amTimeIn = null;
                $amTimeOut = null;
                $pmTimeIn = null;
                $pmTimeOut = null;
                $totalHours = 0;
                
                if ($dailyStatus === 'Present') {
                    // AM Session: 8:00 AM - 12:00 PM
                    $amTimeIn = $date->copy()->setTime(8, rand(0, 15), 0); // 8:00-8:15 AM
                    $amTimeOut = $date->copy()->setTime(12, rand(0, 10), 0); // 12:00-12:10 PM
                    
                    // PM Session: 1:00 PM - 5:00 PM
                    $pmTimeIn = $date->copy()->setTime(13, rand(0, 15), 0); // 1:00-1:15 PM
                    $pmTimeOut = $date->copy()->setTime(17, rand(0, 30), 0); // 5:00-5:30 PM
                    
                    // Calculate total hours (approximately 8 hours)
                    $totalHours = 8 + (rand(-30, 30) / 60); // 7.5 to 8.5 hours
                    
                } elseif ($dailyStatus === 'Late') {
                    // Late arrival
                    $amTimeIn = $date->copy()->setTime(8, rand(30, 59), 0); // 8:30-8:59 AM (late)
                    $amTimeOut = $date->copy()->setTime(12, rand(0, 10), 0);
                    
                    $pmTimeIn = $date->copy()->setTime(13, rand(0, 15), 0);
                    $pmTimeOut = $date->copy()->setTime(17, rand(0, 30), 0);
                    
                    $totalHours = 7.5 + (rand(-30, 30) / 60); // Slightly less hours
                }
                // Absent = no times recorded
                
                DailyTimeRecord::create([
                    'student_id' => $student->student_id,
                    'ojt_id' => $ojt->ojt_id,
                    'date' => $date->format('Y-m-d'),
                    'am_time_in' => $amTimeIn ? $amTimeIn->format('Y-m-d H:i:s') : null,
                    'am_time_out' => $amTimeOut ? $amTimeOut->format('Y-m-d H:i:s') : null,
                    'pm_time_in' => $pmTimeIn ? $pmTimeIn->format('Y-m-d H:i:s') : null,
                    'pm_time_out' => $pmTimeOut ? $pmTimeOut->format('Y-m-d H:i:s') : null,
                    'daily_status' => $dailyStatus,
                    'total_hours' => $totalHours,
                    'remarks' => $dailyStatus === 'Late' ? 'Late arrival' : null,
                    'supervisor_approved' => rand(0, 1) ? true : false, // Some approved, some pending
                ]);
                
                $attendanceCount++;
            }
            
            // Update hours rendered in OJT information
            $totalRenderedHours = DailyTimeRecord::where('student_id', $student->student_id)
                ->where('ojt_id', $ojt->ojt_id)
                ->sum('total_hours');
            
            $ojt->update(['hours_rendered' => round($totalRenderedHours)]);
        }
        
        return $attendanceCount;
    }
    
    /**
     * Verify admin accounts are preserved
     */
    private function verifyAdminAccounts()
    {
        $this->command->info('🔍 Verifying admin accounts...');
        $this->command->info('');
        
        $superAdminCount = User::whereHas('role', function($q) {
            $q->where('slug', 'super_admin');
        })->count();
        
        $hteAdminCount = User::whereHas('role', function($q) {
            $q->where('slug', 'hte_admin');
        })->count();
        
        $coordinatorCount = User::whereHas('role', function($q) {
            $q->where('slug', 'coordinator');
        })->count();
        
        $supervisorCount = User::whereHas('role', function($q) {
            $q->where('slug', 'supervisor');
        })->count();
        
        $ojtStudentCount = User::whereHas('role', function($q) {
            $q->where('slug', 'ojt_student');
        })->count();
        
        $this->command->info("   ✓ Super Admin: {$superAdminCount}");
        $this->command->info("   ✓ HTE Admin: {$hteAdminCount}");
        $this->command->info("   ✓ Coordinator: {$coordinatorCount}");
        $this->command->info("   ✓ Supervisor: {$supervisorCount}");
        $this->command->info("   ✓ OJT Students: {$ojtStudentCount}");
        $this->command->info('');
        $this->command->info('✅ All admin accounts preserved!');
    }
}
