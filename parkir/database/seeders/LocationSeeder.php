<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Location::insert([
            [
                'location_name' => 'South Gate Parking',
                'max_motorcycle' => 150,
                'max_car' => 80,
                'max_other' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_name' => 'West Zone Parking',
                'max_motorcycle' => 120,
                'max_car' => 100,
                'max_other' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'location_name' => 'East Entrance Parking',
                'max_motorcycle' => 90,
                'max_car' => 70,
                'max_other' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
