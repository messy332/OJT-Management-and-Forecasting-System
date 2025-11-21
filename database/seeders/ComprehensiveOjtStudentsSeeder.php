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
use App\Models\Evaluation;
use App\Models\OjtFeedback;
use Carbon\Carbon;

class ComprehensiveOjtStudentsSeeder extends Seeder
{
    private $supervisor;
    private $coordinator;
    private $hteAdmin;
    private $ojtRole;
    private $offices;
    private $studentCounter = 1;
    private $perIdCounter = 1;

    public function run(): void
    {
        $this->command->info('🚀 Starting Comprehensive OJT Students Seeder...');

        // Get existing accounts (DO NOT MODIFY THESE)
        $this->supervisor = User::where('email', 'supervisor@gmail.com')->first();
        $this->coordinator = User::where('email', 'coordinator@gmail.com')->first();
        $this->hteAdmin = User::where('email', 'csucc@gmail.com')->first();
        $this->ojtRole = Role::where('slug', 'ojt_student')->first();
        
        // Get offices
        $this->offices = Office::whereIn('id', [9, 10, 11])->get();

        if (!$this->supervisor || !$this->coordinator || !$this->hteAdmin || !$this->ojtRole) {
            $this->command->error('❌ Required accounts not found. Please ensure supervisor, coordinator, and HTE admin exist.');
            return;
        }

        $this->command->info('✅ Found existing accounts:');
        $this->command->info("   - Supervisor: {$this->supervisor->name}");
        $this->command->info("   - Coordinator: {$this->coordinator->name}");
        $this->command->info("   - HTE Admin: {$this->hteAdmin->name}");
        $this->command->info("   - Offices: {$this->offices->count()}");

        // Get the next available student_id (format: 2025-0001)
        $maxStudentId = DB::table('personal_information')->max('student_id');
        
        // Extract numeric part from format like "2025-0001"
        if ($maxStudentId && preg_match('/2025-(\d+)/', $maxStudentId, $matches)) {
            $this->studentCounter = (int)$matches[1] + 1;
        } else {
            $this->studentCounter = 1; // Start from 1 if no 2025 students exist
        }

        // Get max per_id for numeric primary key
        $maxPerId = (int) DB::table('personal_information')->max('per_id');
        $this->perIdCounter = $maxPerId > 0 ? $maxPerId + 1 : 1;

        $startId = sprintf('2025-%04d', $this->studentCounter);
        $this->command->info("\n📝 Creating 50 new OJT students starting from ID: {$startId}");

        // Create 50 students with all related data
        for ($i = 1; $i <= 50; $i++) {
            $this->createCompleteStudent($i);
            
            if ($i % 10 == 0) {
                $this->command->info("   ✓ Created {$i}/50 students...");
            }
        }

        $this->command->info("\n✅ Successfully created 50 OJT students with complete data!");
        $this->command->info('   - Personal Information ✓');
        $this->command->info('   - School Information ✓');
        $this->command->info('   - OJT Information ✓');
        $this->command->info('   - User Accounts ✓');
        $this->command->info('   - DTR Records ✓');
        $this->command->info('   - Tasks ✓');
        $this->command->info('   - Evaluations (Part I & Part II) ✓');
        $this->command->info('   - OJT Feedback ✓');
    }

    private function createCompleteStudent($index)
    {
        // Generate student ID in format: 2025-0001
        $studentId = sprintf('2025-%04d', $this->studentCounter++);
        
        // Check if student already exists
        if (PersonalInformation::where('student_id', $studentId)->exists()) {
            $this->command->warn("   ⚠ Student {$studentId} already exists, skipping...");
            return;
        }
        
        // All IDs use the same numeric value for primary keys
        $perId = $this->perIdCounter;
        $schoolId = $this->perIdCounter;
        $ojtId = $this->perIdCounter;
        $this->perIdCounter++;

        // Random office assignment
        $office = $this->offices->random();
        
        // Generate student data
        $firstName = $this->getFirstName($index);
        $lastName = $this->getLastName($index);
        $fullName = "{$firstName} {$lastName}";
        $email = strtolower(str_replace(' ', '.', $firstName)) . '.' . strtolower($lastName) . '.' . $studentId . '@student.csucc.edu.ph';
        
        // 1. Create Personal Information
        PersonalInformation::create([
            'per_id' => $perId,
            'student_id' => $studentId,
            'fname' => $firstName,
            'lname' => $lastName,
            'age' => rand(18, 24),
            'date_of_birth' => Carbon::now()->subYears(rand(18, 24))->format('Y-m-d'),
            'gender' => ['Male', 'Female'][rand(0, 1)],
            'address' => $this->getRandomAddress(),
            'contact_number' => '09' . rand(100000000, 999999999),
            'email' => $email,
            'username' => strtolower($firstName . $lastName),
            'password' => '12345678', // Plain text for legacy compatibility
            'person_contact' => $this->getRandomName(),
            'person_contact_number' => '09' . rand(100000000, 999999999),
        ]);

        // 2. Create School Information
        SchoolInformation::create([
            'school_id' => $schoolId,
            'student_id' => $studentId,
            'school_name' => 'Cagayan State University - Carig Campus',
            'department' => 'College of Information Technology',
            'course' => ['BSIT', 'BSCS', 'ACT'][rand(0, 2)],
            'year_level' => rand(3, 4),
            'semester' => ['1st Semester', '2nd Semester'][rand(0, 1)],
            'section' => chr(65 + rand(0, 2)), // A, B, or C
            'student_type' => 'Regular',
            'academic_year' => '2024-2025',
            'per_id' => $perId,
        ]);

        // 3. Create OJT Information
        $startDate = Carbon::now()->subMonths(rand(1, 3));
        $endDate = $startDate->copy()->addMonths(4);
        $hoursRendered = rand(100, 400);
        
        OjtInfomation::create([
            'ojt_id' => $ojtId,
            'student_id' => $studentId,
            'school_id' => $schoolId,
            'supervisor_fname' => $this->supervisor->name,
            'coordinator_fname' => $this->coordinator->name,
            'coordinator_contact_number' => '09' . rand(100000000, 999999999),
            'skills_specialization' => ['Web Development', 'Mobile Development', 'Database Management', 'Network Administration'][rand(0, 3)],
            'hte_name' => 'CSUCC',
            'assigned_office' => $office->name,
            'ojt_start_date' => $startDate->format('Y-m-d'),
            'ojt_end_date' => $endDate->format('Y-m-d'),
            'hours_rendered' => $hoursRendered,
            'required_ojt_hours' => 486,
            'ojt_status' => $hoursRendered >= 486 ? 'Completed' : 'Ongoing',
        ]);

        // 4. Create User Account
        User::create([
            'name' => $fullName,
            'email' => $email,
            'password' => Hash::make('12345678'),
            'role_id' => $this->ojtRole->id,
            'is_active' => true,
            'must_change_password' => true,
            'is_default_password' => true,
        ]);

        // 5. Create DTR Records (20-30 random records)
        $this->createDTRRecords($studentId, $ojtId, $startDate, rand(20, 30));

        // 6. Create Tasks (3-5 tasks per student)
        $this->createTasks($studentId, $ojtId, rand(3, 5));

        // 7. Create Evaluation (Part I by Supervisor, Part II by Coordinator)
        $this->createEvaluation($studentId, $ojtId);

        // 8. Create OJT Feedback
        $this->createOjtFeedback($studentId, $office->id);
    }

    private function createDTRRecords($studentId, $ojtId, $startDate, $count)
    {
        for ($i = 0; $i < $count; $i++) {
            $date = $startDate->copy()->addDays($i * 2); // Every 2 days
            
            // AM shift: 8:00 AM - 12:00 PM
            $amTimeIn = $date->copy()->setTime(8, rand(0, 15), 0);
            $amTimeOut = $date->copy()->setTime(12, 0, 0);
            
            // PM shift: 1:00 PM - 5:00 PM
            $pmTimeIn = $date->copy()->setTime(13, 0, 0);
            $pmTimeOut = $date->copy()->setTime(17, rand(0, 30), 0);
            
            $amStatus = rand(0, 9) > 1 ? 'Present' : 'Absent'; // 90% present
            $pmStatus = rand(0, 9) > 1 ? 'Present' : 'Absent'; // 90% present
            
            $totalHours = 0;
            if ($amStatus === 'Present') $totalHours += 4;
            if ($pmStatus === 'Present') $totalHours += 4;
            
            $dailyStatus = ($amStatus === 'Present' && $pmStatus === 'Present') ? 'Present' : 
                          (($amStatus === 'Absent' && $pmStatus === 'Absent') ? 'Absent' : 'Half Day');
            
            DailyTimeRecord::create([
                'student_id' => $studentId,
                'ojt_id' => $ojtId,
                'date' => $date->format('Y-m-d'),
                'am_time_in' => $amStatus === 'Present' ? $amTimeIn : null,
                'am_time_out' => $amStatus === 'Present' ? $amTimeOut : null,
                'pm_time_in' => $pmStatus === 'Present' ? $pmTimeIn : null,
                'pm_time_out' => $pmStatus === 'Present' ? $pmTimeOut : null,
                'am_status' => $amStatus,
                'pm_status' => $pmStatus,
                'daily_status' => $dailyStatus,
                'total_hours' => $totalHours,
                'remarks' => rand(0, 9) > 8 ? 'Late arrival' : null,
            ]);
        }
    }

    private function createTasks($studentId, $ojtId, $count)
    {
        $taskTitles = [
            'Database Design and Implementation',
            'Frontend Development - User Interface',
            'Backend API Development',
            'System Testing and Documentation',
            'Code Review and Optimization',
            'Bug Fixing and Maintenance',
            'Feature Implementation',
            'User Manual Creation',
            'System Deployment',
            'Performance Optimization'
        ];

        for ($i = 0; $i < $count; $i++) {
            $deadline = Carbon::now()->addDays(rand(-10, 30));
            $isCompleted = $deadline->isPast() && rand(0, 9) > 3; // 60% completion rate for past tasks
            
            Task::create([
                'student_id' => $studentId,
                'ojt_id' => $ojtId,
                'assigned_by' => $this->supervisor->name,
                'title' => $taskTitles[array_rand($taskTitles)],
                'description' => 'Complete the assigned task according to specifications and submit for review.',
                'deadline' => $deadline->format('Y-m-d'),
                'priority' => ['Low', 'Medium', 'High'][rand(0, 2)],
                'status' => $isCompleted ? 'Completed' : (['Assigned', 'In Progress'][rand(0, 1)]),
                'student_notes' => $isCompleted ? 'Task completed successfully' : null,
                'supervisor_feedback' => $isCompleted ? 'Good work!' : null,
                'completed_at' => $isCompleted ? $deadline->copy()->addDays(rand(1, 3)) : null,
            ]);
        }
    }

    private function createEvaluation($studentId, $ojtId)
    {
        // Part I - Supervisor Evaluation (20 criteria, 1-5 scale)
        $part1Data = [
            'part1_reports_on_time' => rand(3, 5),
            'part1_reports_regularly' => rand(3, 5),
            'part1_request_permission' => rand(3, 5),
            'part1_knows_work_well' => rand(3, 5),
            'part1_completes_assignment' => rand(3, 5),
            'part1_works_with_speed' => rand(3, 5),
            'part1_ensures_quality' => rand(4, 5),
            'part1_produces_output' => rand(3, 5),
            'part1_displays_resourcefulness' => rand(3, 5),
            'part1_requires_less_supervision' => rand(3, 5),
            'part1_has_initiative' => rand(4, 5),
            'part1_shows_interest' => rand(3, 5),
            'part1_accepts_suggestions' => rand(4, 5),
            'part1_cooperates_well' => rand(3, 5),
            'part1_exhibits_honesty' => rand(4, 5),
            'part1_follows_instruction' => rand(4, 5),
            'part1_observes_safety' => rand(4, 5),
            'part1_accepts_responsibility' => rand(3, 5),
            'part1_respects_superiors' => rand(3, 5),
            'part1_shows_friendliness' => rand(3, 5),
        ];
        
        $part1Total = array_sum($part1Data);
        
        // Part II - Coordinator Evaluation
        $inPlantPerformance = rand(50, 60);
        $coordinatorAppraisal = rand(35, 40);
        $finalGrade = $inPlantPerformance + $coordinatorAppraisal;
        
        Evaluation::create(array_merge([
            'student_id' => $studentId,
            'ojt_id' => $ojtId,
            'evaluator_id' => $this->supervisor->id,
            'evaluation_date' => Carbon::now()->subDays(rand(1, 30))->format('Y-m-d'),
            
            // Part I data
            'part1_total_points' => $part1Total,
            'part1_strengths' => 'Shows good technical skills and willingness to learn. Demonstrates professionalism.',
            'part1_weaknesses' => 'Could improve time management and communication skills.',
            'part1_comments' => 'Overall good performance. Keep up the good work.',
            'part1_evaluator_id' => $this->supervisor->id,
            'part1_submitted_at' => Carbon::now()->subDays(rand(1, 30)),
            
            // Part II data
            'part2_in_plant_performance' => $inPlantPerformance,
            'part2_coordinator_appraisal' => $coordinatorAppraisal,
            'part2_final_grade' => $finalGrade,
            'part2_comments' => 'Student has shown consistent progress throughout the OJT period.',
            'part2_evaluator_id' => $this->coordinator->id,
            'part2_submitted_at' => Carbon::now()->subDays(rand(1, 15)),
            
            // Training Supervisor's Feedback Form
            'feedback_supervisor_name' => $this->supervisor->name,
            'feedback_department' => 'IT Department',
            'feedback_company' => $office->name,
            'feedback_monitoring_date' => Carbon::now()->subDays(rand(1, 20))->format('Y-m-d'),
            'feedback_punctual' => ['SA', 'A', 'N'][rand(0, 2)],
            'feedback_knowledge' => ['SA', 'A'][rand(0, 1)],
            'feedback_teamwork' => ['SA', 'A'][rand(0, 1)],
            'feedback_tasks' => ['SA', 'A', 'N'][rand(0, 2)],
            'feedback_policies' => ['SA', 'A'][rand(0, 1)],
            'feedback_conduct' => ['SA', 'A'][rand(0, 1)],
            'feedback_traits' => ['A', 'N'][rand(0, 1)],
            'feedback_problems' => rand(0, 9) > 7 ? 'Minor issues with time management' : null,
            'feedback_concerns' => rand(0, 9) > 8 ? 'Student needs more guidance on complex tasks' : null,
        ], $part1Data));
    }

    private function createOjtFeedback($studentId, $officeId)
    {
        $feedbacks = [
            'The OJT experience has been very valuable for my professional growth.',
            'My supervisor provides excellent guidance and support.',
            'The tasks assigned are relevant to my course and career goals.',
            'The work environment is conducive to learning.',
            'I appreciate the opportunity to apply theoretical knowledge in practice.',
        ];
        
        OjtFeedback::create([
            'student_id' => $studentId,
            'office_id' => $officeId,
            'feedback' => $feedbacks[array_rand($feedbacks)],
            'rating' => rand(4, 5),
            'status' => 'pending',
        ]);
    }

    // Helper methods for generating realistic names and addresses
    private function getFirstName($index)
    {
        $names = [
            'John', 'Jane', 'Michael', 'Sarah', 'David', 'Emily', 'James', 'Maria',
            'Robert', 'Jennifer', 'William', 'Linda', 'Richard', 'Patricia', 'Joseph',
            'Elizabeth', 'Thomas', 'Susan', 'Charles', 'Jessica', 'Daniel', 'Karen',
            'Matthew', 'Nancy', 'Anthony', 'Lisa', 'Mark', 'Betty', 'Donald', 'Margaret',
            'Steven', 'Sandra', 'Paul', 'Ashley', 'Andrew', 'Kimberly', 'Joshua', 'Emily',
            'Kenneth', 'Donna', 'Kevin', 'Michelle', 'Brian', 'Carol', 'George', 'Amanda',
            'Edward', 'Melissa', 'Ronald', 'Deborah'
        ];
        return $names[$index % count($names)];
    }

    private function getLastName($index)
    {
        $names = [
            'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis',
            'Rodriguez', 'Martinez', 'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson',
            'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin', 'Lee', 'Perez', 'Thompson',
            'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson', 'Walker',
            'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Nguyen', 'Hill', 'Flores',
            'Green', 'Adams', 'Nelson', 'Baker', 'Hall', 'Rivera', 'Campbell', 'Mitchell',
            'Carter', 'Roberts'
        ];
        return $names[($index * 7) % count($names)];
    }

    private function getRandomAddress()
    {
        $streets = ['Main St', 'Oak Ave', 'Maple Dr', 'Pine Rd', 'Cedar Ln', 'Elm St'];
        $barangays = ['Centro', 'Poblacion', 'San Jose', 'Santa Cruz', 'Bagay'];
        return rand(1, 999) . ' ' . $streets[array_rand($streets)] . ', ' . $barangays[array_rand($barangays)] . ', Tuguegarao City';
    }

    private function getRandomName()
    {
        $first = ['Juan', 'Maria', 'Jose', 'Ana', 'Pedro', 'Rosa'];
        $last = ['Dela Cruz', 'Santos', 'Reyes', 'Garcia', 'Ramos'];
        return $first[array_rand($first)] . ' ' . $last[array_rand($last)];
    }
}
