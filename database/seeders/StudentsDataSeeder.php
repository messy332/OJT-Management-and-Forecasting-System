<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class StudentsDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();
        $studentRole = Role::where('slug', 'ojt_student')->first();

        // Generate 100 students across the 4 tables following FK chain:
        // personal_information (per_id) -> school_information (school_id) -> ojt_infomation (ojt_id) -> attendance

        for ($i = 0; $i < 100; $i++) {
            // Generate a single student_id to use across all related tables
            do {
                $studentId = (string) $faker->numerify('STU#####');
            } while (DB::table('personal_information')->where('student_id', $studentId)->exists());

            // personal_information
            $perId = (int) (DB::table('personal_information')->max('per_id') ?? 0) + 1;
            $first = $faker->firstName();
            $last = $faker->lastName();
            $email = Str::lower($first.'.'.$last.$faker->numberBetween(1,999)).'@example.com';

            // Realistic: age and DOB consistent (target ~19)
            $age = 19;
            $dob = (now()->copy()->subYears($age)->subDays(rand(0, 365)))->format('Y-m-d');

            DB::table('personal_information')->insert([
                'per_id' => $perId,
                'student_id' => $studentId,
                'fname' => $first,
                'lname' => $last,
                'age' => $age,
                'date_of_birth' => $dob,
                'gender' => $faker->randomElement(['Male','Female','Other']),
                'address' => $faker->streetAddress(),
                'contact_number' => $faker->numerify('+63##########'),
                'email' => $email,
                'username' => Str::slug($first.$last.$faker->numberBetween(1,999)),
                // keep within 40 chars per schema (not a real auth password)
                'password' => substr(Str::random(12), 0, 40),
                'person_contact' => $faker->name(),
                'person_contact_number' => $faker->numerify('+63##########'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // school_information referencing per_id
            $schoolId = (int) (DB::table('school_information')->max('school_id') ?? 0) + 1;
            DB::table('school_information')->insert([
                'school_id' => $schoolId,
                'student_id' => $studentId,
                'school_name' => $faker->randomElement(['State University','City College','Tech Institute']),
                'department' => 'IT',
                'course' => 'BSIT',
                'year_level' => '4th Year',
                'semester' => $faker->randomElement(['1st','2nd']),
                'section' => $faker->bothify('S-##'),
                'student_type' => 'Regular',
                'academic_year' => $faker->randomElement(['2023-2024','2024-2025']),
                'per_id' => $perId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ojt_infomation referencing school_id with realistic period in the recent past (≈3 months)
            $ojtId = (int) (DB::table('ojt_infomation')->max('ojt_id') ?? 0) + 1;
            $start = $faker->dateTimeBetween('-5 months', '-4 months'); // start ~4-5 months ago
            $end = (clone $start)->modify('+'.rand(80, 100).' days');    // 80–100 day window
            $assignedOffice = $faker->randomElement([
                'MIS Office', 'HR Office', 'Finance Office', 'Academic Office', 'Registrar Office', 'Library', 'IT Department'
            ]);
            $requiredHours = 486; // Standard required hours for all students

            // Insert OJT first with placeholder hours; we'll update after generating attendance
            DB::table('ojt_infomation')->insert([
                'ojt_id' => $ojtId,
                'student_id' => $studentId,
                'assigned_office' => $assignedOffice,
                'required_ojt_hours' => $requiredHours,
                'hours_rendered' => 0,
                'ojt_start_date' => $start->format('Y-m-d'),
                'ojt_end_date' => $end->format('Y-m-d'),
                'company_institution' => $faker->name(),
                'coordinator_fname' => $faker->name(),
                'coordinator_contact_number' => $faker->numerify('+63##########'),
                'skills_specialization' => $faker->randomElement(['Network Support','Helpdesk','OA','Web Dev','QA']),
                'ojt_status' => 'Ongoing',
                'register_at' => now(),
                'school_id' => $schoolId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // attendance referencing ojt_id (create 10–12 records strictly within OJT window)
            $attendDays = rand(10, 12);
            $dates = [];
            $cursor = (clone $start);
            // pick spaced working days within the window
            while (count($dates) < $attendDays && $cursor <= $end) {
                // skip weekends sometimes
                if ((int)$cursor->format('N') <= 5) {
                    $dates[] = (clone $cursor);
                }
                $cursor->modify('+'.rand(3,7).' days');
            }

            $totalHours = 0;
            foreach ($dates as $dateObj) {
                // Determine status: mostly Present, some Late, some Excused, rare Absent
                $kind = $faker->randomElement(array_merge(
                    array_fill(0, 6, 'Present'), 
                    array_fill(0, 2, 'Late'), 
                    array_fill(0, 1, 'Excused'),
                    array_fill(0, 1, 'Absent')
                ));
                
                $timeIn = null; $timeOut = null; $status = 'Absent'; $hours = 0;
                
                if ($kind === 'Present') {
                    $hourIn = rand(8, 8); // 8 AM start
                    $minIn = rand(0, 30); // up to 30 minutes variation
                    $timeInDT = (clone $dateObj)->setTime($hourIn, $minIn);
                    $workHours = rand(6, 9); // 6-9 hours of work
                    $timeOutDT = (clone $timeInDT)->modify('+'.$workHours.' hours');
                    $timeIn = $timeInDT->format('Y-m-d H:i:s');
                    $timeOut = $timeOutDT->format('Y-m-d H:i:s');
                    $status = 'Present';
                    $hours = $workHours;
                    $totalHours += $hours;
                } elseif ($kind === 'Late') {
                    $timeInDT = (clone $dateObj)->setTime(8, rand(31, 59)); // Late arrival
                    $workHours = rand(6, 8); // Slightly fewer hours due to late start
                    $timeOutDT = (clone $timeInDT)->modify('+'.$workHours.' hours');
                    $timeIn = $timeInDT->format('Y-m-d H:i:s');
                    $timeOut = $timeOutDT->format('Y-m-d H:i:s');
                    $status = 'Late';
                    $hours = $workHours;
                    $totalHours += $hours;
                } elseif ($kind === 'Excused') {
                    // Excused can have partial hours or full hours
                    if (rand(1, 2) === 1) {
                        // Partial day - came in but left early for valid reason
                        $timeInDT = (clone $dateObj)->setTime(8, rand(0, 30));
                        $workHours = rand(4, 6); // Partial hours
                        $timeOutDT = (clone $timeInDT)->modify('+'.$workHours.' hours');
                        $timeIn = $timeInDT->format('Y-m-d H:i:s');
                        $timeOut = $timeOutDT->format('Y-m-d H:i:s');
                        $hours = $workHours;
                        $totalHours += $hours;
                    } else {
                        // Full day excused - no time in/out but still counts as valid day
                        $timeIn = null;
                        $timeOut = null;
                        $hours = 8; // Give full credit for excused day
                        $totalHours += $hours;
                    }
                    $status = 'Excused';
                } else { // Absent
                    $timeIn = null;
                    $timeOut = null;
                    $status = 'Absent';
                    $hours = 0;
                }

                // All attendance records are for the assigned office (Caraga State University)
                $attOffice = $assignedOffice;

                DB::table('daily_time_records')->updateOrInsert(
                    [
                        'student_id' => $studentId,
                        'date' => $dateObj->format('Y-m-d'),
                    ],
                    [
                        'ojt_id' => $ojtId,
                        'am_time_in' => $timeIn,
                        'am_time_out' => $timeOut,
                        'daily_status' => $status,
                        'total_hours' => $hours,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }

            // Update OJT hours_rendered and status based on totals
            $finalStatus = 'Pending';
            if ($totalHours <= 0) {
                $finalStatus = 'Pending';
            } elseif ($totalHours < $requiredHours) {
                $finalStatus = 'Ongoing';
            } else {
                $finalStatus = 'Completed';
            }
            DB::table('ojt_infomation')
                ->where('ojt_id', $ojtId)
                ->update([
                    'hours_rendered' => $totalHours,
                    'ojt_status' => $finalStatus,
                    'updated_at' => now(),
                ]);

            if ($studentRole) {
                User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => trim($first . ' ' . $last),
                        'password' => Hash::make('12345678'),
                        'role_id' => $studentRole->id,
                        'is_active' => true,
                        'email_verified_at' => now(),
                        'must_change_password' => true,
                        'is_default_password' => true,
                    ]
                );
            }
        }
    }
}
