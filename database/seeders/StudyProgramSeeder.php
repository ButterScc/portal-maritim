<?php

namespace Database\Seeders;

use App\Models\StudyProgram;
use Illuminate\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['code' => 'NTP', 'name' => 'Nautika dan Transportasi Laut', 'level' => 'D4 / Sarjana Terapan', 'description' => 'Mempersiapkan perwira navigasi kapal niaga dengan kompetensi pelayaran, navigasi elektronik, dan manajemen keselamatan.', 'accreditation' => 'Unggul', 'sort_order' => 1],
            ['code' => 'TKP', 'name' => 'Teknika Kapal Niaga', 'level' => 'D4 / Sarjana Terapan', 'description' => 'Fokus pada pengoperasian, perawatan, dan manajemen mesin kapal serta sistem propulsi modern.', 'accreditation' => 'Baik Sekali', 'sort_order' => 2],
            ['code' => 'MPL', 'name' => 'Manajemen Pelabuhan dan Logistik Maritim', 'level' => 'S1', 'description' => 'Mengkaji pengelolaan pelabuhan, rantai pasok maritim, dan operasional terminal peti kemas.', 'accreditation' => 'Baik Sekali', 'sort_order' => 3],
            ['code' => 'KSM', 'name' => 'Keselamatan dan Keamanan Maritim', 'level' => 'S1', 'description' => 'Membekali kemampuan manajemen risiko, tanggap darurat, dan kepatuhan regulasi keselamatan pelayaran.', 'accreditation' => 'Baik', 'sort_order' => 4],
        ];

        foreach ($items as $item) {
            StudyProgram::query()->create($item);
        }
    }
}
