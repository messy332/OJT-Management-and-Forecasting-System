<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class StudentsDataSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Generate 100 students across the 4 tables following FK chain:
        // personal_information (per_id) -> school_information (school_id) -> ojt_infomation (ojt_id) -> attendance

        for ($i = 0; $i < 100; $i++) {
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
                'student_id' => (string) $faker->unique()->numerify('STU#####'),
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
                'student_id' => (string) $faker->unique()->numerify('STU#####'),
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
                'Marvin Inc', 'MIS Office', 'HR Office', 'Finance Office', 'Academic Office', 'Registrar Office', 'Library', 'IT Department'
            ]);
            $requiredHours = $faker->randomElement([240, 360, 480]);

            // Insert OJT first with placeholder hours; we'll update after generating attendance
            DB::table('ojt_infomation')->insert([
                'ojt_id' => $ojtId,
                'student_id' => (string) $faker->unique()->numerify('STU#####'),
                'assigned_office' => $assignedOffice,
                'required_ojt_hours' => $requiredHours,
                'hours_rendered' => 0,
                'ojt_start_date' => $start->format('Y-m-d'),
                'ojt_end_date' => $end->format('Y-m-d'),
                'supervisor_fname' => $faker->name(),
                'coordinator_fname' => $faker->name(),
                'coordinator_contact_number' => $faker->numerify('+63##########'),
                'skills_specialization' => $faker->randomElement(['Network Support','Helpdesk','OA','Web Dev','QA']),
                'ojt_status' => 'Ongoing',
                'remarks' => $faker->sentence(8),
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
                $attendId = (int) (DB::table('attendance')->max('attend_id') ?? 0) + 1;
                // Determine status: mostly Present, few Late, rare Absent
                $kind = $faker->randomElement(array_merge(array_fill(0,7,'Present'), ['Late','Present','Absent']));
                $timeIn = null; $timeOut = null; $status = 'Absent';
                if ($kind === 'Present') {
                    $hourIn = rand(8, 9);
                    $minIn = ($hourIn === 9) ? rand(0, 10) : rand(0, 50);
                    $timeInDT = (clone $dateObj)->setTime($hourIn, $minIn);
                    $timeOutDT = (clone $timeInDT)->modify('+'.rand(8,9).' hours');
                    $timeIn = $timeInDT->format('Y-m-d H:i:s');
                    $timeOut = $timeOutDT->format('Y-m-d H:i:s');
                    $status = 'Present';
                    $totalHours += (int) round(($timeOutDT->getTimestamp() - $timeInDT->getTimestamp())/3600);
                } elseif ($kind === 'Late') {
                    $timeInDT = (clone $dateObj)->setTime(9, rand(15, 45));
                    $timeOutDT = (clone $timeInDT)->modify('+'.rand(8,9).' hours');
                    $timeIn = $timeInDT->format('Y-m-d H:i:s');
                    $timeOut = $timeOutDT->format('Y-m-d H:i:s');
                    $status = 'Late';
                    $totalHours += (int) round(($timeOutDT->getTimestamp() - $timeInDT->getTimestamp())/3600);
                } else { // Absent
                    $status = 'Absent';
                }

                // Assigned office mostly equals OJT office; rare external day
                $attOffice = (rand(1,10) <= 9) ? $assignedOffice : $faker->randomElement(['External Meeting','Field Work']);

                DB::table('attendance')->insert([
                    'attend_id' => $attendId,
                    'student_id' => (string) $faker->numerify('STU#####'),
                    'date' => $dateObj->format('Y-m-d'),
                    'time_in' => $timeIn,
                    'time_out' => $timeOut,
                    'ojt_status' => $status,
                    'assigned_office' => $attOffice,
                    'ojt_id' => $ojtId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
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
        }
    }
}
