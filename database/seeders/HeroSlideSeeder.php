<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    public function run(): void
    {
        $slides = [
            [
                'eyebrow' => 'Penerimaan Taruna 2027 Dibuka',
                'title' => 'Membangun Generasi Pelaut Unggul Nusantara',
                'description' => 'Universitas Maritim Nusantara memadukan pendidikan akademik, praktik pelayaran, dan karakter bahari untuk menyiapkan pemimpin maritim masa depan.',
                'image' => 'images/hero-1.png',
                'image_alt' => 'Kapal latih berlayar di perairan biru Nusantara',
                'caption_title' => 'KM Nusantara Jaya',
                'caption_sub' => 'Pelayaran praktik laut taruna angkatan 2026',
                'primary_label' => 'Jelajahi Pelatihan Bahari',
                'primary_route' => 'courses.index',
                'secondary_label' => 'Cek Jadwal Kapal Latih',
                'secondary_route' => 'schedules.index',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'Armada Kapal Latih Siap Berlayar',
                'title' => 'Belajar Langsung di Laut, Bukan Hanya di Kelas',
                'description' => 'Taruna mengikuti pelayaran terjadwal dengan kapal latih kampus untuk mengasah kompetensi navigasi, keselamatan, dan manajemen pelabuhan.',
                'image' => 'images/hero-2.png',
                'image_alt' => 'Dek kapal latih saat pelayaran praktik',
                'caption_title' => 'KRI Latih Samudra',
                'caption_sub' => 'Latihan navigasi dan keselamatan laut',
                'primary_label' => 'Lihat Jadwal Berlayar',
                'primary_route' => 'schedules.index',
                'secondary_label' => 'Lacak Posisi Kapal',
                'secondary_route' => 'tracking.index',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'eyebrow' => 'Fasilitas Praktik Modern',
                'title' => 'Kampus Maritim dengan Standar Industri Pelayaran',
                'description' => 'Dari simulator jembatan navigasi hingga laboratorium mesin kapal, setiap fasilitas dirancang untuk pengalaman belajar yang nyata dan relevan.',
                'image' => 'images/hero-3.png',
                'image_alt' => 'Fasilitas simulator navigasi maritim',
                'caption_title' => 'Simulator Bridge Nusantara',
                'caption_sub' => 'Pusat praktik navigasi modern',
                'primary_label' => 'Lihat Fasilitas Kampus',
                'primary_route' => 'facilities',
                'secondary_label' => 'Kenali Profil Kampus',
                'secondary_route' => 'profile',
                'sort_order' => 3,
                'is_active' => true,
            ],
        ];

        foreach ($slides as $slide) {
            HeroSlide::query()->create($slide);
        }
    }
}
