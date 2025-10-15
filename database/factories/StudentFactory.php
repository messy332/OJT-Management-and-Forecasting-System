<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        $offices = [
            'MIS Office', 'HR Office', 'Finance Office', 'Academic Office',
            'Registrar Office', 'Library', 'IT Department', 'Other',
        ];

        return [
            'student_id' => strtoupper($this->faker->bothify('STU-#####')),
            'name' => $this->faker->name(),
            'course' => $this->faker->randomElement(['BSIT','BSBA','BSA','BSN','BEED','BSED']),
            'year_level' => $this->faker->randomElement(['1st','2nd','3rd','4th']),
            'office' => $this->faker->randomElement($offices),
        ];
    }
}