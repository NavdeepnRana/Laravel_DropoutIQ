<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::factory()->count(4)->create();

        Student::insert([
            ['name' => 'Manoj Pawar', 'age' => 16, 'gender' => 'male', 'caste' => 'OBC', 'class' => 10, 'section' => 'A', 'school_id' => 1, 'enrollment_date' => now()->subYears(2)->toDateString(), 'family_income' => 90000, 'parent_education' => 'Primary', 'parent_occupation' => 'Labour', 'marks_percentage' => 35, 'attendance_percentage' => 42, 'status' => 'dropout', 'dropout_date' => now()->subMonths(4)->toDateString(), 'dropout_reason' => 'Financial Issues', 'risk_level' => 'high', 'remarks' => 'Left for work', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sita Kumari', 'age' => 15, 'gender' => 'female', 'caste' => 'SC', 'class' => 9, 'section' => 'B', 'school_id' => 2, 'enrollment_date' => now()->subYears(2)->toDateString(), 'family_income' => 110000, 'parent_education' => 'Secondary', 'parent_occupation' => 'Domestic Worker', 'marks_percentage' => 38, 'attendance_percentage' => 48, 'status' => 'dropout', 'dropout_date' => now()->subMonths(3)->toDateString(), 'dropout_reason' => 'Family Migration', 'risk_level' => 'high', 'remarks' => 'Shifted city', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Kiran Rao', 'age' => 17, 'gender' => 'other', 'caste' => 'ST', 'class' => 11, 'section' => 'A', 'school_id' => 3, 'enrollment_date' => now()->subYears(2)->toDateString(), 'family_income' => 120000, 'parent_education' => 'Primary', 'parent_occupation' => 'Farmer', 'marks_percentage' => 37, 'attendance_percentage' => 45, 'status' => 'dropout', 'dropout_date' => now()->subMonths(2)->toDateString(), 'dropout_reason' => 'Health Problems', 'risk_level' => 'high', 'remarks' => 'Medical leave', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Sneha Iyer', 'age' => 14, 'gender' => 'female', 'caste' => 'General', 'class' => 8, 'section' => 'C', 'school_id' => 3, 'enrollment_date' => now()->subYears(1)->toDateString(), 'family_income' => 220000, 'parent_education' => 'Graduate', 'parent_occupation' => 'Driver', 'marks_percentage' => 41, 'attendance_percentage' => 49, 'status' => 'active', 'dropout_date' => null, 'dropout_reason' => null, 'risk_level' => 'high', 'remarks' => 'Needs counselling', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Arjun Menon', 'age' => 13, 'gender' => 'male', 'caste' => 'OBC', 'class' => 7, 'section' => 'A', 'school_id' => 1, 'enrollment_date' => now()->subYears(1)->toDateString(), 'family_income' => 180000, 'parent_education' => 'Secondary', 'parent_occupation' => 'Shopkeeper', 'marks_percentage' => 67, 'attendance_percentage' => 75, 'status' => 'active', 'dropout_date' => null, 'dropout_reason' => null, 'risk_level' => 'low', 'remarks' => 'Steady', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Nisha Gupta', 'age' => 15, 'gender' => 'female', 'caste' => 'General', 'class' => 10, 'section' => 'B', 'school_id' => 2, 'enrollment_date' => now()->subYears(1)->toDateString(), 'family_income' => 250000, 'parent_education' => 'Graduate', 'parent_occupation' => 'Clerk', 'marks_percentage' => 72, 'attendance_percentage' => 81, 'status' => 'active', 'dropout_date' => null, 'dropout_reason' => null, 'risk_level' => 'low', 'remarks' => 'Good performance', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
