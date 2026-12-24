<?php

namespace Database\Seeders;

use App\Models\ShipPosition;
use App\Models\TrainingShip;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class ShipPositionSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'km-nusantara-jaya' => [
                'positions' => [
                    ['latitude' => -6.1025, 'longitude' => 105.8850, 'speed_knots' => 11.2, 'heading' => 45, 'recorded_at' => '2026-05-10 06:30:00'],
                    ['latitude' => -6.0100, 'longitude' => 106.0000, 'speed_knots' => 11.8, 'heading' => 45, 'recorded_at' => '2026-05-10 07:10:00'],
                    ['latitude' => -5.9600, 'longitude' => 106.0600, 'speed_knots' => 12.0, 'heading' => 45, 'recorded_at' => '2026-05-10 07:50:00'],
                    ['latitude' => -5.9210, 'longitude' => 106.1210, 'speed_knots' => 12.4, 'heading' => 45, 'recorded_at' => '2026-05-10 08:30:00'],
                ],
            ],
            'kri-latih-samudra' => [
                'positions' => [
                    ['latitude' => -7.1945, 'longitude' => 112.7320, 'speed_knots' => 9.5, 'heading' => 280, 'recorded_at' => '2026-05-10 06:20:00'],
                    ['latitude' => -7.0500, 'longitude' => 112.7200, 'speed_knots' => 9.8, 'heading' => 280, 'recorded_at' => '2026-05-10 07:05:00'],
                    ['latitude' => -6.9600, 'longitude' => 112.7300, 'speed_knots' => 10.0, 'heading' => 280, 'recorded_at' => '2026-05-10 07:45:00'],
                    ['latitude' => -6.8820, 'longitude' => 112.7400, 'speed_knots' => 10.1, 'heading' => 280, 'recorded_at' => '2026-05-10 08:25:00'],
                ],
            ],
            'km-bahari-mandiri' => [
                'positions' => [
                    ['latitude' => -3.4500, 'longitude' => 114.3500, 'speed_knots' => 6.0, 'heading' => 90, 'recorded_at' => '2026-05-10 06:10:00'],
                    ['latitude' => -3.3800, 'longitude' => 114.4700, 'speed_knots' => 4.2, 'heading' => 90, 'recorded_at' => '2026-05-10 07:00:00'],
                    ['latitude' => -3.3200, 'longitude' => 114.5900, 'speed_knots' => 0.0, 'heading' => 90, 'recorded_at' => '2026-05-10 07:50:00'],
                ],
            ],
            'km-cakra-laut' => [
                'positions' => [
                    ['latitude' => 4.1500, 'longitude' => 98.6000, 'speed_knots' => 8.0, 'heading' => 135, 'recorded_at' => '2026-05-10 06:40:00'],
                    ['latitude' => 4.0800, 'longitude' => 98.6400, 'speed_knots' => 8.3, 'heading' => 135, 'recorded_at' => '2026-05-10 07:10:00'],
                    ['latitude' => 4.0200, 'longitude' => 98.6700, 'speed_knots' => 8.5, 'heading' => 135, 'recorded_at' => '2026-05-10 07:40:00'],
                    ['latitude' => 3.9950, 'longitude' => 98.7000, 'speed_knots' => 8.7, 'heading' => 135, 'recorded_at' => '2026-05-10 08:10:00'],
                ],
            ],
        ];

        $ships = TrainingShip::query()->pluck('id', 'slug');

        foreach ($data as $slug => $shipData) {
            foreach ($shipData['positions'] as $position) {
                ShipPosition::query()->create([
                    'training_ship_id' => $ships[$slug],
                    'latitude' => $position['latitude'],
                    'longitude' => $position['longitude'],
                    'speed_knots' => $position['speed_knots'],
                    'heading' => $position['heading'],
                    'recorded_at' => Carbon::parse($position['recorded_at']),
                ]);
            }
        }
    }
}
