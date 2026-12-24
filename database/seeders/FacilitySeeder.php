<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Simulator Bridge Navigasi', 'description' => 'Ruang simulator jembatan kapal dengan skenario pelayaran realistis untuk latihan navigasi dan pengambilan keputusan.', 'icon' => 'bridge', 'image' => 'images/hero-3.png', 'sort_order' => 1],
            ['name' => 'Laboratorium Mesin Kapal', 'description' => 'Fasilitas praktik perawatan dan pengoperasian mesin kapal, sistem pompa, dan kelistrikan kelautan.', 'icon' => 'engine', 'image' => 'images/course-2.png', 'sort_order' => 2],
            ['name' => 'Kapal Latih KM Nusantara Jaya', 'description' => 'Kapal latih utama untuk pelayaran praktik taruna dengan rute pelabuhan-pelabuhan Indonesia.', 'icon' => 'ship', 'image' => 'images/hero-1.png', 'sort_order' => 3],
            ['name' => 'Kolam Survival & Pemadam', 'description' => 'Sarana latihan keselamatan laut, pemadaman kebakaran, dan prosedur keadaan darurat.', 'icon' => 'safety', 'image' => 'images/course-1.png', 'sort_order' => 4],
            ['name' => 'Pusat Logistik Maritim', 'description' => 'Laboratorium simulasi operasional terminal, bongkar muat, dan manajemen rantai pasok pelabuhan.', 'icon' => 'port', 'image' => 'images/course-3.png', 'sort_order' => 5],
            ['name' => 'Ruang Komando Pelacakan', 'description' => 'Pusat pemantauan posisi kapal latih secara real-time untuk mendukung keselamatan pelayaran praktik.', 'icon' => 'radar', 'image' => 'images/hero-2.png', 'sort_order' => 6],
        ];

        foreach ($items as $item) {
            Facility::query()->create($item);
        }
    }
}
