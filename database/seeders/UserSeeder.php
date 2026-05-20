<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::insert([
            ['name' => 'Admin User', 'email' => 'admin@gmail.com', 'password' => Hash::make('admin123'), 'role' => 'admin', 'school_id' => null, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Amit Verma', 'email' => 'amit.teacher@gmail.com', 'password' => Hash::make('teacher123'), 'role' => 'teacher', 'school_id' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Priya Nair', 'email' => 'priya.teacher@gmail.com', 'password' => Hash::make('teacher123'), 'role' => 'teacher', 'school_id' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
