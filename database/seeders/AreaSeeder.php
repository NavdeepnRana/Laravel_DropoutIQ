<?php

namespace Database\Seeders;

use App\Models\Area;
use Illuminate\Database\Seeder;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Area::insert([
            ['name' => 'Kothrud Zone', 'district' => 'Pune', 'state' => 'Maharashtra', 'pincode' => '411038', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Anna Nagar Zone', 'district' => 'Chennai', 'state' => 'Tamil Nadu', 'pincode' => '600040', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
