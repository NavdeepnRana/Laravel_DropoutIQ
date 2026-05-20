<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        School::insert([
            ['name' => 'Vidya Niketan School', 'area_id' => 1, 'address' => 'Karve Road, Pune', 'phone' => '9876543210', 'email' => 'vidya@example.com', 'principal_name' => 'Anita Sharma', 'total_capacity' => 800, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Shivaji Public School', 'area_id' => 1, 'address' => 'Paud Road, Pune', 'phone' => '9876501234', 'email' => 'shivaji@example.com', 'principal_name' => 'Rakesh Kumar', 'total_capacity' => 700, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Lotus Matric School', 'area_id' => 2, 'address' => 'Anna Nagar West, Chennai', 'phone' => '9840012345', 'email' => 'lotus@example.com', 'principal_name' => 'Meena Iyer', 'total_capacity' => 650, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
