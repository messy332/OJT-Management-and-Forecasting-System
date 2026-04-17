<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Faker\Factory as Faker;
use Faker\Generator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentsDataSeeder extends Seeder
{
    private const TARGET_DEMO_STUDENTS = 100;

    public function run(): void
    {
        $faker = Faker::create();
        $studentRole = Role::where('slug', 'ojt_student')->first();
        $forceReseed = filter_var(env('SEED_STUDENTS_FORCE', false), FILTER_VALIDATE_BOOL);
        $totalStudentRows = DB::table('personal_information')->count();

        // Normalize existing demo/student emails from @example.com to @gmail.com
        // so running db:seed also fixes old records already in the database.
        $normalizedPersonalEmails = DB::table('personal_information')
            ->where('email', 'like', '%@example.com')
            ->update([
                'email' => DB::raw("REPLACE(email, '@example.com', '@gmail.com')"),
                'updated_at' => now(),
            ]);

        $normalizedUserEmails = 0;
        if ($studentRole) {
            $normalizedUserEmails = DB::table('users')
                ->where('role_id', $studentRole->id)
                ->where('email', 'like', '%@example.com')
                ->update([
                    'email' => DB::raw("REPLACE(email, '@example.com', '@gmail.com')"),
                    'updated_at' => now(),
                ]);
        }

        if ($normalizedPersonalEmails > 0 || $normalizedUserEmails > 0) {
            $this->command?->info("StudentsDataSeeder normalized emails: personal_information={$normalizedPersonalEmails}, users={$normalizedUserEmails}.");
        }

        // Safety guard:
        // If there is already any student data, skip demo generation by default.
        // This keeps repeated `php artisan db:seed` runs fast on shared/dev databases.
        if (!$forceReseed && $totalStudentRows > 0) {
            $this->command?->info('StudentsDataSeeder skipped: existing student records detected. Set SEED_STUDENTS_FORCE=true to run demo generation.');
            return;
        }

        $existingDemoCount = DB::table('personal_information')
            ->where('student_id', 'like', 'STU%')
            ->count();

        $toCreate = $forceReseed
            ? self::TARGET_DEMO_STUDENTS
            : max(0, self::TARGET_DEMO_STUDENTS - $existingDemoCount);

        if ($toCreate === 0) {
            $this->command?->info('StudentsDataSeeder skipped: demo student target already reached. Set SEED_STUDENTS_FORCE=true to reseed.');
            return;
        }

        $this->command?->info("StudentsDataSeeder: creating {$toCreate} demo student(s).");

        $nextPerId = (int) (DB::table('personal_information')->max('per_id') ?? 0) + 1;
        $nextSchoolId = (int) (DB::table('school_information')->max('school_id') ?? 0) + 1;
        $nextOjtId = (int) (DB::table('ojt_infomation')->max('ojt_id') ?? 0) + 1;

        $existingStudentIds = DB::table('personal_information')
            ->where('student_id', 'like', 'STU%')
            ->pluck('student_id')
            ->all();
        $usedStudentIds = array_fill_keys($existingStudentIds, true);

        for ($i = 0; $i < $toCreate; $i++) {
            $studentId = $this->generateUniqueStudentId($faker, $usedStudentIds);

            $perId = $nextPerId++;
            $schoolId = $nextSchoolId++;
            $ojtId = $nextOjtId++;

            $first = $faker->firstName();
            $last = $faker->lastName();
            $email = Str::lower($first . '.' . $last . $faker->numberBetween(1, 999)) . '@gmail.com';
            $timestamp = now();

            $age = 19;
            $dob = now()->copy()->subYears($age)->subDays(rand(0, 365))->format('Y-m-d');

            DB::table('personal_information')->insert([
                'per_id' => $perId,
                'student_id' => $studentId,
                'fname' => $first,
                'lname' => $last,
                'age' => $age,
                'date_of_birth' => $dob,
                'gender' => $faker->randomElement(['Male', 'Female', 'Other']),
                'address' => $faker->streetAddress(),
                'contact_number' => $faker->numerify('+63##########'),
                'email' => $email,
                'username' => Str::slug($first . $last . $faker->numberBetween(1, 999)),
                'password' => substr(Str::random(12), 0, 40),
                'person_contact' => $faker->name(),
                'person_contact_number' => $faker->numerify('+63##########'),
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);

            DB::table('school_information')->insert([
                'school_id' => $schoolId,
                'student_id' => $studentId,
                'school_name' => $faker->randomElement(['State University', 'City College', 'Tech Institute']),
                'department' => 'IT',
                'course' => 'BSIT',
                'year_level' => '4th Year',
                'semester' => $faker->randomElement(['1st', '2nd']),
                'section' => $faker->bothify('S-##'),
                'student_type' => 'Regular',
                'academic_year' => $faker->randomElement(['2023-2024', '2024-2025']),
                'per_id' => $perId,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);

            $start = $faker->dateTimeBetween('-5 months', '-4 months');
            $end = (clone $start)->modify('+' . rand(80, 100) . ' days');
            $assignedOffice = $faker->randomElement([
                'MIS Office', 'HR Office', 'Finance Office', 'Academic Office', 'Registrar Office', 'Library', 'IT Department',
            ]);
            $requiredHours = 486;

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
                'skills_specialization' => $faker->randomElement(['Network Support', 'Helpdesk', 'OA', 'Web Dev', 'QA']),
                'ojt_status' => 'Ongoing',
                'register_at' => $timestamp,
                'school_id' => $schoolId,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);

            $attendDays = rand(10, 12);
            $dates = [];
            $cursor = clone $start;

            while (count($dates) < $attendDays && $cursor <= $end) {
                if ((int) $cursor->format('N') <= 5) {
                    $dates[] = clone $cursor;
                }
                $cursor->modify('+' . rand(3, 7) . ' days');
            }

            $totalHours = 0;

            foreach ($dates as $dateObj) {
                $kind = $faker->randomElement(array_merge(
                    array_fill(0, 6, 'Present'),
                    array_fill(0, 2, 'Late'),
                    array_fill(0, 1, 'Excused'),
                    array_fill(0, 1, 'Absent')
                ));

                $timeIn = null;
                $timeOut = null;
                $status = 'Absent';
                $hours = 0;

                if ($kind === 'Present') {
                    $timeInDT = (clone $dateObj)->setTime(8, rand(0, 30));
                    $workHours = rand(6, 9);
                    $timeOutDT = (clone $timeInDT)->modify('+' . $workHours . ' hours');
                    $timeIn = $timeInDT->format('Y-m-d H:i:s');
                    $timeOut = $timeOutDT->format('Y-m-d H:i:s');
                    $status = 'Present';
                    $hours = $workHours;
                    $totalHours += $hours;
                } elseif ($kind === 'Late') {
                    $timeInDT = (clone $dateObj)->setTime(8, rand(31, 59));
                    $workHours = rand(6, 8);
                    $timeOutDT = (clone $timeInDT)->modify('+' . $workHours . ' hours');
                    $timeIn = $timeInDT->format('Y-m-d H:i:s');
                    $timeOut = $timeOutDT->format('Y-m-d H:i:s');
                    $status = 'Late';
                    $hours = $workHours;
                    $totalHours += $hours;
                } elseif ($kind === 'Excused') {
                    if (rand(1, 2) === 1) {
                        $timeInDT = (clone $dateObj)->setTime(8, rand(0, 30));
                        $workHours = rand(4, 6);
                        $timeOutDT = (clone $timeInDT)->modify('+' . $workHours . ' hours');
                        $timeIn = $timeInDT->format('Y-m-d H:i:s');
                        $timeOut = $timeOutDT->format('Y-m-d H:i:s');
                        $hours = $workHours;
                        $totalHours += $hours;
                    } else {
                        $hours = 8;
                        $totalHours += $hours;
                    }
                    $status = 'Excused';
                }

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
                        'updated_at' => $timestamp,
                        'created_at' => $timestamp,
                    ]
                );
            }

            $finalStatus = 'Pending';
            if ($totalHours > 0 && $totalHours < $requiredHours) {
                $finalStatus = 'Ongoing';
            } elseif ($totalHours >= $requiredHours) {
                $finalStatus = 'Completed';
            }

            DB::table('ojt_infomation')
                ->where('ojt_id', $ojtId)
                ->update([
                    'hours_rendered' => $totalHours,
                    'ojt_status' => $finalStatus,
                    'updated_at' => $timestamp,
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

    private function generateUniqueStudentId(Generator $faker, array &$usedStudentIds): string
    {
        for ($attempt = 0; $attempt < 500; $attempt++) {
            $candidate = (string) $faker->numerify('STU#####');
            if (!isset($usedStudentIds[$candidate])) {
                $usedStudentIds[$candidate] = true;
                return $candidate;
            }
        }

        throw new \RuntimeException('Unable to generate unique STU student_id after many attempts.');
    }
}
