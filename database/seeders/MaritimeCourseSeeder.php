<?php

namespace Database\Seeders;

use App\Models\MaritimeCourse;
use Illuminate\Database\Seeder;

class MaritimeCourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['slug' => 'basic-safety-training', 'title' => 'Basic Safety Training (BST)', 'category' => 'Keselamatan', 'description' => 'Pelatihan dasar keselamatan laut yang mencakup teknik bertahan hidup, pemadaman kebakaran, pertolongan pertama, dan keselamatan pribadi.', 'duration_days' => 5, 'requirements' => 'Sehat jasmani dan rohani, usia minimal 18 tahun, fotokopi identitas.', 'image' => 'images/course-1.png', 'is_featured' => true, 'is_active' => true],
            ['slug' => 'navigasi-radar-ecdis', 'title' => 'Navigasi Radar & ECDIS', 'category' => 'Navigasi', 'description' => 'Pelatihan operasional radar, ARPA, dan ECDIS untuk mendukung navigasi kapal yang aman dan sesuai standar internasional.', 'duration_days' => 7, 'requirements' => 'Memiliki dasar pengetahuan navigasi atau sedang menempuh pendidikan nautika.', 'image' => 'images/course-4.png', 'is_featured' => true, 'is_active' => true],
            ['slug' => 'manajemen-terminal-peti-kemas', 'title' => 'Manajemen Terminal Peti Kemas', 'category' => 'Logistik', 'description' => 'Membekali peserta dengan pengetahuan operasional terminal, bongkar muat, dan manajemen alur peti kemas pelabuhan.', 'duration_days' => 4, 'requirements' => 'Mahasiswa, lulusan pelayaran/logistik, atau pekerja industri pelabuhan.', 'image' => 'images/course-3.png', 'is_featured' => true, 'is_active' => true],
            ['slug' => 'advanced-fire-fighting', 'title' => 'Advanced Fire Fighting (AFF)', 'category' => 'Keselamatan', 'description' => 'Pelatihan lanjutan penanggulangan kebakaran di kapal, komando darurat, dan penggunaan peralatan pemadam tingkat lanjut.', 'duration_days' => 4, 'requirements' => 'Telah mengikuti Basic Safety Training (BST) yang masih berlaku.', 'image' => 'images/course-1.png', 'is_featured' => false, 'is_active' => true],
            ['slug' => 'engine-room-simulator', 'title' => 'Engine Room Simulator (ERS)', 'category' => 'Teknik', 'description' => 'Simulasi pengoperasian kamar mesin kapal untuk melatih respons teknis, perawatan sistem, dan penanganan gangguan mesin.', 'duration_days' => 6, 'requirements' => 'Taruna teknika atau tenaga mesin kapal dengan pengetahuan dasar permesinan.', 'image' => 'images/course-2.png', 'is_featured' => false, 'is_active' => true],
            ['slug' => 'operator-radio-gmdss', 'title' => 'Operator Radio GMDSS', 'category' => 'Navigasi', 'description' => 'Pelatihan komunikasi maritim GMDSS untuk operasi radio kapal, prosedur darurat, dan koordinasi keselamatan pelayaran.', 'duration_days' => 10, 'requirements' => 'Kemampuan bahasa Inggris dasar dan pemahaman prosedur komunikasi maritim.', 'image' => 'images/course-4.png', 'is_featured' => false, 'is_active' => true],
        ];

        foreach ($courses as $course) {
            MaritimeCourse::query()->create($course);
        }
    }
}
