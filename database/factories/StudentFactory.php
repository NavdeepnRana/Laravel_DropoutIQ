<?php

namespace Database\Factories;

use App\Services\StudentService;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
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
        $attendance = fake()->numberBetween(35, 98);
        $marks = fake()->numberBetween(30, 95);
        $status = fake()->randomElement(['active', 'active', 'dropout', 'transferred']);
        $dropout = $status === 'dropout';
        return [
            'name' => fake()->randomElement(['Aarav Singh', 'Diya Patel', 'Rohan Mehta', 'Saanvi Reddy', 'Kabir Sharma', 'Ishita Nair', 'Aditya Rao', 'Pooja Yadav', 'Rahul Das', 'Neha Kulkarni']),
            'age' => fake()->numberBetween(10, 18),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'caste' => fake()->randomElement(['SC', 'ST', 'OBC', 'General']),
            'class' => fake()->numberBetween(5, 12),
            'section' => fake()->randomElement(['A', 'B', 'C']),
            'school_id' => fake()->numberBetween(1, 3),
            'enrollment_date' => fake()->date(),
            'family_income' => fake()->numberBetween(80000, 500000),
            'parent_education' => fake()->randomElement(['Primary', 'Secondary', 'Graduate']),
            'parent_occupation' => fake()->randomElement(['Farmer', 'Driver', 'Teacher', 'Labour']),
            'marks_percentage' => $marks,
            'attendance_percentage' => $attendance,
            'status' => $status,
            'dropout_date' => $dropout ? fake()->dateTimeBetween('-1 year', 'now') : null,
            'dropout_reason' => $dropout ? fake()->randomElement(['Financial Issues', 'Family Migration', 'Health Problems']) : null,
            'risk_level' => app(StudentService::class)->calculateRisk($attendance, $marks),
            'remarks' => fake()->sentence(),
        ];
    }
}
