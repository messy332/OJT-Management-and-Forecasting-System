<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Attendance;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create 50 students
        $students = Student::factory()->count(50)->create();

        // Give each student 10–25 attendance records
        foreach ($students as $student) {
            $count = rand(10,25);
            Attendance::factory()
                ->count($count)
                ->make()
                ->each(function ($a) use ($student) {
                    // Link attendance to student's string student_id
                    $a->student_id = $student->student_id;
                    $a->save();
                });
        }
    }
}