<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::query()->updateOrCreate(
            ['key' => 'sambutan-pimpinan'],
            [
                'title' => 'Sambutan Pimpinan',
                'content' => [
                    'name' => 'Laksamana Muda (Purn.) Dr. Arif Prasetyo, M.Mar.',
                    'role' => 'Rektor Universitas Maritim Nusantara',
                    'photo' => 'images/leader.jpg',
                    'quote' => 'Laut adalah masa depan Indonesia. Di Universitas Maritim Nusantara, kami mendidik taruna bukan hanya untuk menguasai ilmu pelayaran, tetapi juga untuk memimpin dengan integritas, ketangguhan, dan rasa tanggung jawab terhadap bangsa.',
                    'message' => 'Kami berkomitmen menghadirkan pendidikan maritim yang relevan dengan kebutuhan industri, didukung armada kapal latih, fasilitas praktik modern, dan jejaring mitra pelayaran nasional maupun internasional.',
                ],
            ]
        );

        Page::query()->updateOrCreate(
            ['key' => 'profil-visi-misi'],
            [
                'title' => 'Profil & Visi Misi',
                'content' => [
                    'about' => 'Universitas Maritim Nusantara adalah perguruan tinggi yang berfokus pada pendidikan, riset, dan pengabdian di bidang kemaritiman. Kampus ini menjadi pusat pengembangan sumber daya manusia pelayaran yang siap berkontribusi bagi kekuatan maritim Indonesia.',
                    'vision' => 'Menjadi universitas maritim unggul yang menghasilkan lulusan berdaya saing global, berkarakter bahari, dan berkontribusi nyata bagi kejayaan maritim Indonesia pada tahun 2035.',
                    'missions' => [
                        'Menyelenggarakan pendidikan maritim yang berkualitas, adaptif, dan berstandar industri pelayaran nasional maupun internasional.',
                        'Mengembangkan riset dan inovasi di bidang pelayaran, logistik, keselamatan laut, dan teknologi maritim.',
                        'Membangun karakter taruna yang disiplin, tangguh, berintegritas, dan berjiwa bahari.',
                        'Memperluas kerja sama dengan industri pelayaran, pelabuhan, dan lembaga maritim dalam dan luar negeri.',
                        'Memberikan pengabdian kepada masyarakat pesisir dan ekosistem maritim Indonesia.',
                    ],
                    'values' => [
                        ['title' => 'Integritas', 'description' => 'Menjunjung kejujuran dan tanggung jawab dalam setiap tindakan.'],
                        ['title' => 'Ketangguhan', 'description' => 'Siap menghadapi tantangan laut dan perubahan industri.'],
                        ['title' => 'Keunggulan', 'description' => 'Mengejar standar tertinggi dalam pendidikan dan praktik maritim.'],
                        ['title' => 'Semangat Bahari', 'description' => 'Mencintai laut sebagai identitas dan amanah bangsa Indonesia.'],
                    ],
                ],
            ]
        );
    }
}
