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

        // Ensure roles exist (user role assumed id=2 elsewhere, but we only seed domain tables here)

        // Generate 100 students across the 4 tables following FK chain:
        // personal_information (per_id) -> school_information (school_id) -> ojt_infomation (ojt_id) -> attendance

        for ($i = 0; $i < 100; $i++) {
            // personal_information
            $perId = (int) (DB::table('personal_information')->max('per_id') ?? 0) + 1;
            $first = $faker->firstName();
            $last = $faker->lastName();
            $email = Str::lower($first.'.'.$last.$faker->numberBetween(1,999)).'@example.com';

            DB::table('personal_information')->insert([
                'per_id' => $perId,
                'student_id' => (string) $faker->unique()->numerify('STU#####'),
                'fname' => $first,
                'lname' => $last,
                'age' => $faker->numberBetween(18, 30),
                'date_of_birth' => $faker->date('Y-m-d', '-18 years'),
                'gender' => $faker->randomElement(['Male','Female']),
                'address' => $faker->address(),
                'contact_number' => $faker->phoneNumber(),
                'email' => $email,
                'username' => Str::slug($first.$last.$faker->numberBetween(1,999)),
                'password' => bcrypt('password'),
                'person_contact' => $faker->name(),
                'person_contact_number' => $faker->phoneNumber(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // school_information referencing per_id
            $schoolId = (int) (DB::table('school_information')->max('school_id') ?? 0) + 1;
            DB::table('school_information')->insert([
                'school_id' => $schoolId,
                'student_id' => (string) $faker->unique()->numerify('STU#####'),
                'school_name' => $faker->randomElement(['State University','City College','Tech Institute']),
                'department' => $faker->randomElement(['IT','Engineering','Business','Arts']),
                'course' => $faker->randomElement(['BSIT','BSCS','BSECE','BBA']),
                'year_level' => $faker->randomElement(['1st','2nd','3rd','4th']),
                'semester' => $faker->randomElement(['1st','2nd']),
                'section' => $faker->bothify('S-##'),
                'student_type' => $faker->randomElement(['Regular','Irregular']),
                'academic_year' => $faker->randomElement(['2023-2024','2024-2025']),
                'per_id' => $perId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // ojt_infomation referencing school_id
            $ojtId = (int) (DB::table('ojt_infomation')->max('ojt_id') ?? 0) + 1;
            $start = $faker->dateTimeBetween('-6 months', '-1 months');
            $end = (clone $start)->modify('+'.rand(30,120).' days');

            DB::table('ojt_infomation')->insert([
                'ojt_id' => $ojtId,
                'student_id' => (string) $faker->unique()->numerify('STU#####'),
                'assigned_office' => $faker->company(),
                'required_ojt_hours' => $faker->randomElement([240, 360, 480]),
                'hours_rendered' => $faker->numberBetween(0, 240),
                'ojt_start_date' => $start->format('Y-m-d'),
                'ojt_end_date' => $end->format('Y-m-d'),
                'supervisor_fname' => $faker->name(),
                'coordinator_fname' => $faker->name(),
                'coordinator_contact_number' => $faker->phoneNumber(),
                'skills_specialization' => $faker->randomElement(['Web Dev','Networking','Data','QA']),
                'ojt_status' => $faker->randomElement(['Ongoing','Completed','Pending']),
                'remarks' => $faker->sentence(8),
                'register_at' => now(),
                'school_id' => $schoolId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // attendance referencing ojt_id (create 10 random days)
            $attendDays = rand(8, 15);
            for ($d = 0; $d < $attendDays; $d++) {
                $attendId = (int) (DB::table('attendance')->max('attend_id') ?? 0) + 1;
                $date = $faker->dateTimeBetween('-2 months', 'now');
                $timeIn = (clone $date)->setTime(8, rand(0,30));
                $timeOut = (clone $timeIn)->modify('+'.rand(6,9).' hours');

                DB::table('attendance')->insert([
                    'attend_id' => $attendId,
                    'student_id' => (string) $faker->numerify('STU#####'),
                    'date' => $date->format('Y-m-d'),
                    'time_in' => $timeIn->format('Y-m-d H:i:s'),
                    'time_out' => $timeOut->format('Y-m-d H:i:s'),
                    'ojt_status' => $faker->randomElement(['Present','Absent','Excused']),
                    'assigned_office' => $faker->company(),
                    'ojt_id' => $ojtId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
