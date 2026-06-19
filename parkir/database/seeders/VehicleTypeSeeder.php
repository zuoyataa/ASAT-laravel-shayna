<?php

namespace Database\Seeders;

use App\Models\VehicleType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VehicleTypeSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        VehicleType::insert([
            [
                'jenis' => 'motorcycle',
                'perjam_pertama' => 2000,
                'perjam_berikutnya' => 1500,
                'max_perhari' => 20000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis' => 'car',
                'perjam_pertama' => 5000,
                'perjam_berikutnya' => 4000,
                'max_perhari' => 50000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'jenis' => 'other',
                'perjam_pertama' => 8000,
                'perjam_berikutnya' => 7000,
                'max_perhari' => 80000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
