<?php

namespace Database\Seeders;

use App\Models\TrainingShip;
use Illuminate\Database\Seeder;

class TrainingShipSeeder extends Seeder
{
    public function run(): void
    {
        $ships = [
            [
                'slug' => 'km-nusantara-jaya',
                'name' => 'KM Nusantara Jaya',
                'code' => 'KM-NJ-01',
                'is_active' => true,
                'planned_route' => [[-6.1025, 105.8850], [-5.8500, 106.2000], [-5.4500, 106.6000], [-5.1000, 107.0000]],
            ],
            [
                'slug' => 'kri-latih-samudra',
                'name' => 'KRI Latih Samudra',
                'code' => 'KRI-LS-02',
                'is_active' => true,
                'planned_route' => [[-7.1945, 112.7320], [-6.8000, 112.7500], [-6.2000, 112.8000], [-5.5000, 113.0000]],
            ],
            [
                'slug' => 'km-bahari-mandiri',
                'name' => 'KM Bahari Mandiri',
                'code' => 'KM-BM-03',
                'is_active' => true,
                'planned_route' => [[-3.3200, 114.5900], [-3.0000, 114.8000], [-2.5000, 115.2000]],
            ],
            [
                'slug' => 'km-cakra-laut',
                'name' => 'KM Cakra Laut',
                'code' => 'KM-CL-04',
                'is_active' => true,
                'planned_route' => [[4.1500, 98.6000], [3.9000, 98.8000], [3.6000, 99.0000]],
            ],
        ];

        foreach ($ships as $ship) {
            TrainingShip::query()->create($ship);
        }
    }
}
