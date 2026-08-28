<?php

namespace Database\Factories;

use App\Models\Gender;
use App\Models\Program;
use App\Models\Student;
use App\Models\YearLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'student_id' => fake()->unique()->numerify('##-####-###'),
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->lastName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'mobile_number' => fake()->numerify('09#########'),
            'date_of_birth' => fake()->date('Y-m-d', '-16 years'),
            'gender_id' => Gender::factory(),
            'program_id' => Program::factory(),
            'year_level_id' => YearLevel::factory(),
            'address' => fake()->address(),
            'profile_picture' => 'profile_pictures/'.fake()->uuid().'.jpg',
        ];
    }
}
