<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'slug' => 'wisuda-taruna-angkatan-2026',
                'title' => 'Wisuda Taruna Angkatan 2026, Siap Mengabdi di Laut Nusantara',
                'tipe' => 'berita',
                'published_at' => '2026-05-12',
                'author' => 'Humas UMN',
                'image' => 'images/news-1.png',
                'excerpt' => 'Universitas Maritim Nusantara melepas 420 taruna dalam upacara wisuda yang khidmat, menandai kesiapan mereka bergabung di industri pelayaran nasional.',
                'body' => [
                    'Universitas Maritim Nusantara menggelar upacara wisuda taruna Angkatan 2026 di Auditorium Bahari kampus. Sebanyak 420 taruna resmi dilantik setelah menyelesaikan pendidikan akademik dan praktik pelayaran.',
                    'Rektor menegaskan pentingnya integritas, disiplin, dan keselamatan sebagai nilai utama pelaut profesional. Para wisudawan diharapkan mampu menjawab kebutuhan industri maritim yang terus berkembang.',
                    'Acara juga dihadiri oleh perwakilan mitra industri pelayaran, pelabuhan, dan alumni yang telah berkiprah di berbagai sektor maritim nasional maupun internasional.',
                ],
            ],
            [
                'slug' => 'kerja-sama-pelabuhan-internasional',
                'title' => 'Kerja Sama Baru dengan Pelabuhan Internasional untuk Magang Taruna',
                'tipe' => 'berita',
                'published_at' => '2026-05-05',
                'author' => 'Biro Kerja Sama',
                'image' => 'images/news-2.png',
                'excerpt' => 'UMN menandatangani nota kesepahaman dengan mitra pelabuhan internasional untuk membuka kesempatan magang dan riset logistik maritim.',
                'body' => [
                    'Universitas Maritim Nusantara memperluas jejaring kerja sama global melalui penandatanganan nota kesepahaman dengan mitra pelabuhan internasional.',
                    'Kerja sama ini mencakup program magang taruna, pertukaran pengetahuan operasional pelabuhan, serta riset bersama di bidang logistik maritim dan keberlanjutan.',
                    'Melalui program ini, taruna akan mendapatkan pengalaman langsung dalam ekosistem pelabuhan modern dan standar operasional internasional.',
                ],
            ],
            [
                'slug' => 'penerimaan-taruna-baru-2027',
                'title' => 'Penerimaan Taruna Baru Tahun Akademik 2027 Resmi Dibuka',
                'tipe' => 'pengumuman',
                'published_at' => '2026-04-28',
                'author' => 'Panitia Penerimaan',
                'image' => 'images/news-3.png',
                'excerpt' => 'Pendaftaran calon taruna baru telah dibuka. Calon pendaftar dapat mempersiapkan dokumen dan memilih program studi maritim yang sesuai minat.',
                'body' => [
                    'Universitas Maritim Nusantara membuka pendaftaran taruna baru untuk Tahun Akademik 2027. Pendaftaran tersedia untuk seluruh program studi maritim.',
                    'Calon pendaftar diwajibkan menyiapkan dokumen akademik, hasil pemeriksaan kesehatan, dan persyaratan administrasi sesuai ketentuan masing-masing program studi.',
                    'Informasi lengkap mengenai jadwal seleksi, persyaratan, dan tahapan pendaftaran dapat diperoleh melalui layanan informasi kampus.',
                ],
            ],
            [
                'slug' => 'simulator-navigasi-generasi-baru',
                'title' => 'UMN Resmikan Simulator Navigasi Generasi Baru untuk Praktik Taruna',
                'tipe' => 'berita',
                'published_at' => '2026-04-20',
                'author' => 'Humas UMN',
                'image' => 'images/hero-3.png',
                'excerpt' => 'Fasilitas simulator terbaru ini menghadirkan skenario pelayaran realistis untuk meningkatkan kesiapan taruna sebelum praktik laut.',
                'body' => [
                    'Universitas Maritim Nusantara meresmikan Simulator Navigasi Generasi Baru di Pusat Pelatihan Bahari kampus. Fasilitas ini mendukung pembelajaran berbasis skenario.',
                    'Simulator dapat mereplikasi berbagai kondisi cuaca, kepadatan lalu lintas laut, dan situasi darurat sehingga taruna dapat berlatih mengambil keputusan dengan aman.',
                    'Pengadaan fasilitas ini merupakan bagian dari komitmen UMN untuk menghadirkan pendidikan maritim yang selaras dengan perkembangan teknologi pelayaran.',
                ],
            ],
            [
                'slug' => 'jadwal-pemeliharaan-kapal-latih-mei',
                'title' => 'Jadwal Pemeliharaan Kapal Latih Periode Mei 2026',
                'tipe' => 'pengumuman',
                'published_at' => '2026-04-15',
                'author' => 'Unit Armada Latih',
                'image' => 'images/hero-2.png',
                'excerpt' => 'Pemeliharaan rutin armada kapal latih dilaksanakan untuk memastikan keselamatan dan kesiapan pelayaran praktik taruna.',
                'body' => [
                    'Unit Armada Latih Universitas Maritim Nusantara melaksanakan pemeliharaan rutin pada sejumlah kapal latih selama periode Mei 2026.',
                    'Pemeliharaan mencakup pemeriksaan mesin, sistem navigasi, perlengkapan keselamatan, dan kelayakan lambung kapal.',
                    'Jadwal pelayaran praktik yang terdampak akan diinformasikan melalui halaman Jadwal Kapal Latih dan pengumuman resmi kampus.',
                ],
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->create($post);
        }
    }
}
