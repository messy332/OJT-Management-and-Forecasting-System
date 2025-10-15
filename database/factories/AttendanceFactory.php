<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Carbon\Carbon;

class AttendanceFactory extends Factory
{
    public function definition(): array
    {
        // Random workday within last 45 days
        $date = Carbon::now()->subDays(rand(0,45))->format('Y-m-d');

        // Random time-in between 8:00 and 10:00
        $timeIn = Carbon::parse($date.' 08:00')->addMinutes(rand(0,120));

        // 70% chance there is a timeout 4-9 hours later
        $hasTimeout = $this->faker->boolean(70);
        $timeOut = $hasTimeout ? (clone $timeIn)->addHours(rand(4,9)) : null;

        $status = $timeOut ? 'COMPLETE' : 'IN';

        return [
            // IMPORTANT: set student_id when creating, do not default here
            'student_id' => null, // to be filled by seeder
            'date' => $date,
            'time_in' => $timeIn,
            'time_out' => $timeOut,
            'status' => $status,
            'office' => $this->faker->randomElement([
                'MIS Office','HR Office','Finance Office','Academic Office',
                'Registrar Office','Library','IT Department','Other'
            ]),
        ];
    }
}