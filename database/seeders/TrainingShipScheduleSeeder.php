<?php

namespace Database\Seeders;

use App\Models\MaritimeCourse;
use App\Models\TrainingShip;
use App\Models\TrainingShipSchedule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TrainingShipScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        $items = [
            ['ship_slug' => 'km-nusantara-jaya', 'course_slug' => 'navigasi-radar-ecdis', 'departure_port' => 'Pelabuhan Tanjung Priok', 'destination' => 'Pelabuhan Tanjung Perak', 'departure_date' => $today->copy()->addDays(3)->toDateString(), 'return_date' => $today->copy()->addDays(10)->toDateString(), 'quota' => 40, 'status' => 'terjadwal', 'notes' => 'Pelayaran praktik navigasi lintas selat.'],
            ['ship_slug' => 'kri-latih-samudra', 'course_slug' => 'basic-safety-training', 'departure_port' => 'Pelabuhan Tanjung Perak', 'destination' => 'Perairan Laut Jawa', 'departure_date' => $today->copy()->subDay()->toDateString(), 'return_date' => $today->copy()->addDays(5)->toDateString(), 'quota' => 35, 'status' => 'berlayar', 'notes' => 'Latihan keselamatan dan manuver dasar.'],
            ['ship_slug' => 'km-bahari-mandiri', 'course_slug' => 'manajemen-terminal-peti-kemas', 'departure_port' => 'Pelabuhan Banjarmasin', 'destination' => 'Pelabuhan Makassar', 'departure_date' => $today->copy()->addDays(7)->toDateString(), 'return_date' => $today->copy()->addDays(12)->toDateString(), 'quota' => 30, 'status' => 'terjadwal', 'notes' => 'Kunjungan praktik operasional terminal.'],
            ['ship_slug' => 'km-cakra-laut', 'course_slug' => 'operator-radio-gmdss', 'departure_port' => 'Pelabuhan Belawan', 'destination' => 'Pelabuhan Batam', 'departure_date' => $today->copy()->addDays(12)->toDateString(), 'return_date' => $today->copy()->addDays(18)->toDateString(), 'quota' => 25, 'status' => 'terjadwal', 'notes' => 'Praktik komunikasi maritim jarak jauh.'],
            ['ship_slug' => 'km-nusantara-jaya', 'course_slug' => 'engine-room-simulator', 'departure_port' => 'Pelabuhan Tanjung Priok', 'destination' => 'Pelabuhan Semarang', 'departure_date' => $today->copy()->addDays(20)->toDateString(), 'return_date' => $today->copy()->addDays(24)->toDateString(), 'quota' => 28, 'status' => 'terjadwal', 'notes' => 'Pelayaran dukungan praktik ruang mesin.'],
            ['ship_slug' => 'kri-latih-samudra', 'course_slug' => 'advanced-fire-fighting', 'departure_port' => 'Pelabuhan Tanjung Perak', 'destination' => 'Pelabuhan Benoa', 'departure_date' => $today->copy()->addDays(28)->toDateString(), 'return_date' => $today->copy()->addDays(35)->toDateString(), 'quota' => 32, 'status' => 'terjadwal', 'notes' => 'Latihan tanggap darurat dan pemadaman.'],
            ['ship_slug' => 'km-bahari-mandiri', 'course_slug' => 'basic-safety-training', 'departure_port' => 'Pelabuhan Makassar', 'destination' => 'Pelabuhan Bitung', 'departure_date' => $today->copy()->subDays(20)->toDateString(), 'return_date' => $today->copy()->subDays(12)->toDateString(), 'quota' => 30, 'status' => 'selesai', 'notes' => 'Pelayaran praktik selesai dengan aman.'],
            ['ship_slug' => 'km-cakra-laut', 'course_slug' => 'navigasi-radar-ecdis', 'departure_port' => 'Pelabuhan Belawan', 'destination' => 'Pelabuhan Tanjung Priok', 'departure_date' => $today->copy()->addDays(2)->toDateString(), 'return_date' => $today->copy()->addDays(9)->toDateString(), 'quota' => 24, 'status' => 'batal', 'notes' => 'Dibatalkan karena pemeliharaan navigasi.'],
        ];

        $ships = TrainingShip::query()->pluck('id', 'slug');
        $courses = MaritimeCourse::query()->pluck('id', 'slug');

        foreach ($items as $item) {
            TrainingShipSchedule::query()->create([
                'training_ship_id' => $ships[$item['ship_slug']],
                'maritime_course_id' => $courses[$item['course_slug']],
                'departure_port' => $item['departure_port'],
                'destination' => $item['destination'],
                'departure_date' => $item['departure_date'],
                'return_date' => $item['return_date'],
                'quota' => $item['quota'],
                'status' => $item['status'],
                'notes' => $item['notes'],
            ]);
        }
    }
}
