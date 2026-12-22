<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PublicData
{
    public static function heroSlides(): array
    {
        return [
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
            ],
        ];
    }

    public static function stats(): array
    {
        return [
            ['value' => '4.850+', 'label' => 'Taruna Aktif', 'icon' => 'academic'],
            ['value' => '4 Kapal', 'label' => 'Armada Latih', 'icon' => 'ship'],
            ['value' => '96%', 'label' => 'Serapan Pelayaran', 'icon' => 'badge'],
        ];
    }

    public static function leaderGreeting(): array
    {
        return [
            'name' => 'Laksamana Muda (Purn.) Dr. Arif Prasetyo, M.Mar.',
            'role' => 'Rektor Universitas Maritim Nusantara',
            'photo' => 'images/leader.jpg',
            'quote' => 'Laut adalah masa depan Indonesia. Di Universitas Maritim Nusantara, kami mendidik taruna bukan hanya untuk menguasai ilmu pelayaran, tetapi juga untuk memimpin dengan integritas, ketangguhan, dan rasa tanggung jawab terhadap bangsa.',
            'message' => 'Kami berkomitmen menghadirkan pendidikan maritim yang relevan dengan kebutuhan industri, didukung armada kapal latih, fasilitas praktik modern, dan jejaring mitra pelayaran nasional maupun internasional.',
        ];
    }

    public static function profile(): array
    {
        return [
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
        ];
    }

    public static function studyPrograms(): array
    {
        return [
            ['code' => 'NTP', 'name' => 'Nautika dan Transportasi Laut', 'level' => 'D4 / Sarjana Terapan', 'description' => 'Mempersiapkan perwira navigasi kapal niaga dengan kompetensi pelayaran, navigasi elektronik, dan manajemen keselamatan.', 'accreditation' => 'Unggul'],
            ['code' => 'TKP', 'name' => 'Teknika Kapal Niaga', 'level' => 'D4 / Sarjana Terapan', 'description' => 'Fokus pada pengoperasian, perawatan, dan manajemen mesin kapal serta sistem propulsi modern.', 'accreditation' => 'Baik Sekali'],
            ['code' => 'MPL', 'name' => 'Manajemen Pelabuhan dan Logistik Maritim', 'level' => 'S1', 'description' => 'Mengkaji pengelolaan pelabuhan, rantai pasok maritim, dan operasional terminal peti kemas.', 'accreditation' => 'Baik Sekali'],
            ['code' => 'KSM', 'name' => 'Keselamatan dan Keamanan Maritim', 'level' => 'S1', 'description' => 'Membekali kemampuan manajemen risiko, tanggap darurat, dan kepatuhan regulasi keselamatan pelayaran.', 'accreditation' => 'Baik'],
        ];
    }

    public static function facilities(): array
    {
        return [
            ['name' => 'Simulator Bridge Navigasi', 'description' => 'Ruang simulator jembatan kapal dengan skenario pelayaran realistis untuk latihan navigasi dan pengambilan keputusan.', 'icon' => 'bridge', 'image' => 'images/hero-3.png'],
            ['name' => 'Laboratorium Mesin Kapal', 'description' => 'Fasilitas praktik perawatan dan pengoperasian mesin kapal, sistem pompa, dan kelistrikan kelautan.', 'icon' => 'engine', 'image' => 'images/course-2.png'],
            ['name' => 'Kapal Latih KM Nusantara Jaya', 'description' => 'Kapal latih utama untuk pelayaran praktik taruna dengan rute pelabuhan-pelabuhan Indonesia.', 'icon' => 'ship', 'image' => 'images/hero-1.png'],
            ['name' => 'Kolam Survival & Pemadam', 'description' => 'Sarana latihan keselamatan laut, pemadaman kebakaran, dan prosedur keadaan darurat.', 'icon' => 'safety', 'image' => 'images/course-1.png'],
            ['name' => 'Pusat Logistik Maritim', 'description' => 'Laboratorium simulasi operasional terminal, bongkar muat, dan manajemen rantai pasok pelabuhan.', 'icon' => 'port', 'image' => 'images/course-3.png'],
            ['name' => 'Ruang Komando Pelacakan', 'description' => 'Pusat pemantauan posisi kapal latih secara real-time untuk mendukung keselamatan pelayaran praktik.', 'icon' => 'radar', 'image' => 'images/hero-2.png'],
        ];
    }

    public static function posts(): array
    {
        return [
            ['slug' => 'wisuda-taruna-angkatan-2026', 'title' => 'Wisuda Taruna Angkatan 2026, Siap Mengabdi di Laut Nusantara', 'category' => 'Berita', 'date' => '12 Mei 2026', 'date_iso' => '2026-05-12', 'author' => 'Humas UMN', 'image' => 'images/news-1.png', 'excerpt' => 'Universitas Maritim Nusantara melepas 420 taruna dalam upacara wisuda yang khidmat, menandai kesiapan mereka bergabung di industri pelayaran nasional.', 'body' => ['Universitas Maritim Nusantara menggelar upacara wisuda taruna Angkatan 2026 di Auditorium Bahari kampus. Sebanyak 420 taruna resmi dilantik setelah menyelesaikan pendidikan akademik dan praktik pelayaran.', 'Rektor menegaskan pentingnya integritas, disiplin, dan keselamatan sebagai nilai utama pelaut profesional. Para wisudawan diharapkan mampu menjawab kebutuhan industri maritim yang terus berkembang.', 'Acara juga dihadiri oleh perwakilan mitra industri pelayaran, pelabuhan, dan alumni yang telah berkiprah di berbagai sektor maritim nasional maupun internasional.']],
            ['slug' => 'kerja-sama-pelabuhan-internasional', 'title' => 'Kerja Sama Baru dengan Pelabuhan Internasional untuk Magang Taruna', 'category' => 'Berita', 'date' => '5 Mei 2026', 'date_iso' => '2026-05-05', 'author' => 'Biro Kerja Sama', 'image' => 'images/news-2.png', 'excerpt' => 'UMN menandatangani nota kesepahaman dengan mitra pelabuhan internasional untuk membuka kesempatan magang dan riset logistik maritim.', 'body' => ['Universitas Maritim Nusantara memperluas jejaring kerja sama global melalui penandatanganan nota kesepahaman dengan mitra pelabuhan internasional.', 'Kerja sama ini mencakup program magang taruna, pertukaran pengetahuan operasional pelabuhan, serta riset bersama di bidang logistik maritim dan keberlanjutan.', 'Melalui program ini, taruna akan mendapatkan pengalaman langsung dalam ekosistem pelabuhan modern dan standar operasional internasional.']],
            ['slug' => 'penerimaan-taruna-baru-2027', 'title' => 'Penerimaan Taruna Baru Tahun Akademik 2027 Resmi Dibuka', 'category' => 'Pengumuman', 'date' => '28 Apr 2026', 'date_iso' => '2026-04-28', 'author' => 'Panitia Penerimaan', 'image' => 'images/news-3.png', 'excerpt' => 'Pendaftaran calon taruna baru telah dibuka. Calon pendaftar dapat mempersiapkan dokumen dan memilih program studi maritim yang sesuai minat.', 'body' => ['Universitas Maritim Nusantara membuka pendaftaran taruna baru untuk Tahun Akademik 2027. Pendaftaran tersedia untuk seluruh program studi maritim.', 'Calon pendaftar diwajibkan menyiapkan dokumen akademik, hasil pemeriksaan kesehatan, dan persyaratan administrasi sesuai ketentuan masing-masing program studi.', 'Informasi lengkap mengenai jadwal seleksi, persyaratan, dan tahapan pendaftaran dapat diperoleh melalui layanan informasi kampus.']],
            ['slug' => 'simulator-navigasi-generasi-baru', 'title' => 'UMN Resmikan Simulator Navigasi Generasi Baru untuk Praktik Taruna', 'category' => 'Berita', 'date' => '20 Apr 2026', 'date_iso' => '2026-04-20', 'author' => 'Humas UMN', 'image' => 'images/hero-3.png', 'excerpt' => 'Fasilitas simulator terbaru ini menghadirkan skenario pelayaran realistis untuk meningkatkan kesiapan taruna sebelum praktik laut.', 'body' => ['Universitas Maritim Nusantara meresmikan Simulator Navigasi Generasi Baru di Pusat Pelatihan Bahari kampus. Fasilitas ini mendukung pembelajaran berbasis skenario.', 'Simulator dapat mereplikasi berbagai kondisi cuaca, kepadatan lalu lintas laut, dan situasi darurat sehingga taruna dapat berlatih mengambil keputusan dengan aman.', 'Pengadaan fasilitas ini merupakan bagian dari komitmen UMN untuk menghadirkan pendidikan maritim yang selaras dengan perkembangan teknologi pelayaran.']],
            ['slug' => 'jadwal-pemeliharaan-kapal-latih-mei', 'title' => 'Jadwal Pemeliharaan Kapal Latih Periode Mei 2026', 'category' => 'Pengumuman', 'date' => '15 Apr 2026', 'date_iso' => '2026-04-15', 'author' => 'Unit Armada Latih', 'image' => 'images/hero-2.png', 'excerpt' => 'Pemeliharaan rutin armada kapal latih dilaksanakan untuk memastikan keselamatan dan kesiapan pelayaran praktik taruna.', 'body' => ['Unit Armada Latih Universitas Maritim Nusantara melaksanakan pemeliharaan rutin pada sejumlah kapal latih selama periode Mei 2026.', 'Pemeliharaan mencakup pemeriksaan mesin, sistem navigasi, perlengkapan keselamatan, dan kelayakan lambung kapal.', 'Jadwal pelayaran praktik yang terdampak akan diinformasikan melalui halaman Jadwal Kapal Latih dan pengumuman resmi kampus.']],
        ];
    }

    public static function courses(): array
    {
        return [
            ['slug' => 'basic-safety-training', 'title' => 'Basic Safety Training (BST)', 'category' => 'Keselamatan', 'description' => 'Pelatihan dasar keselamatan laut yang mencakup teknik bertahan hidup, pemadaman kebakaran, pertolongan pertama, dan keselamatan pribadi.', 'duration_days' => 5, 'requirements' => 'Sehat jasmani dan rohani, usia minimal 18 tahun, fotokopi identitas.', 'image' => 'images/course-1.png', 'featured' => true, 'active' => true],
            ['slug' => 'navigasi-radar-ecdis', 'title' => 'Navigasi Radar & ECDIS', 'category' => 'Navigasi', 'description' => 'Pelatihan operasional radar, ARPA, dan ECDIS untuk mendukung navigasi kapal yang aman dan sesuai standar internasional.', 'duration_days' => 7, 'requirements' => 'Memiliki dasar pengetahuan navigasi atau sedang menempuh pendidikan nautika.', 'image' => 'images/course-4.png', 'featured' => true, 'active' => true],
            ['slug' => 'manajemen-terminal-peti-kemas', 'title' => 'Manajemen Terminal Peti Kemas', 'category' => 'Logistik', 'description' => 'Membekali peserta dengan pengetahuan operasional terminal, bongkar muat, dan manajemen alur peti kemas pelabuhan.', 'duration_days' => 4, 'requirements' => 'Mahasiswa, lulusan pelayaran/logistik, atau pekerja industri pelabuhan.', 'image' => 'images/course-3.png', 'featured' => true, 'active' => true],
            ['slug' => 'advanced-fire-fighting', 'title' => 'Advanced Fire Fighting (AFF)', 'category' => 'Keselamatan', 'description' => 'Pelatihan lanjutan penanggulangan kebakaran di kapal, komando darurat, dan penggunaan peralatan pemadam tingkat lanjut.', 'duration_days' => 4, 'requirements' => 'Telah mengikuti Basic Safety Training (BST) yang masih berlaku.', 'image' => 'images/course-1.png', 'featured' => false, 'active' => true],
            ['slug' => 'engine-room-simulator', 'title' => 'Engine Room Simulator (ERS)', 'category' => 'Teknik', 'description' => 'Simulasi pengoperasian kamar mesin kapal untuk melatih respons teknis, perawatan sistem, dan penanganan gangguan mesin.', 'duration_days' => 6, 'requirements' => 'Taruna teknika atau tenaga mesin kapal dengan pengetahuan dasar permesinan.', 'image' => 'images/course-2.png', 'featured' => false, 'active' => true],
            ['slug' => 'operator-radio-gmdss', 'title' => 'Operator Radio GMDSS', 'category' => 'Navigasi', 'description' => 'Pelatihan komunikasi maritim GMDSS untuk operasi radio kapal, prosedur darurat, dan koordinasi keselamatan pelayaran.', 'duration_days' => 10, 'requirements' => 'Kemampuan bahasa Inggris dasar dan pemahaman prosedur komunikasi maritim.', 'image' => 'images/course-4.png', 'featured' => false, 'active' => true],
        ];
    }

    public static function ships(): array
    {
        return [
            [
                'slug' => 'km-nusantara-jaya',
                'name' => 'KM Nusantara Jaya',
                'code' => 'KM-NJ-01',
                'status' => 'aktif',
                'position' => ['latitude' => -5.9210, 'longitude' => 106.1210, 'speed_knots' => 12.4, 'heading' => 45, 'recorded_at' => '2026-05-10 08:30:00', 'recorded_at_label' => '10 Mei 2026, 08.30 WIB'],
                'track' => [[-6.1025, 105.8850], [-6.0100, 106.0000], [-5.9600, 106.0600], [-5.9210, 106.1210]],
                'planned_route' => [[-6.1025, 105.8850], [-5.8500, 106.2000], [-5.4500, 106.6000], [-5.1000, 107.0000]],
            ],
            [
                'slug' => 'kri-latih-samudra',
                'name' => 'KRI Latih Samudra',
                'code' => 'KRI-LS-02',
                'status' => 'aktif',
                'position' => ['latitude' => -6.8820, 'longitude' => 112.7400, 'speed_knots' => 10.1, 'heading' => 280, 'recorded_at' => '2026-05-10 08:25:00', 'recorded_at_label' => '10 Mei 2026, 08.25 WIB'],
                'track' => [[-7.1945, 112.7320], [-7.0500, 112.7200], [-6.9600, 112.7300], [-6.8820, 112.7400]],
                'planned_route' => [[-7.1945, 112.7320], [-6.8000, 112.7500], [-6.2000, 112.8000], [-5.5000, 113.0000]],
            ],
            [
                'slug' => 'km-bahari-mandiri',
                'name' => 'KM Bahari Mandiri',
                'code' => 'KM-BM-03',
                'status' => 'aktif',
                'position' => ['latitude' => -3.3200, 'longitude' => 114.5900, 'speed_knots' => 0.0, 'heading' => 90, 'recorded_at' => '2026-05-10 07:50:00', 'recorded_at_label' => '10 Mei 2026, 07.50 WITA'],
                'track' => [[-3.4500, 114.3500], [-3.3800, 114.4700], [-3.3200, 114.5900]],
                'planned_route' => [[-3.3200, 114.5900], [-3.0000, 114.8000], [-2.5000, 115.2000]],
            ],
            [
                'slug' => 'km-cakra-laut',
                'name' => 'KM Cakra Laut',
                'code' => 'KM-CL-04',
                'status' => 'aktif',
                'position' => ['latitude' => 3.9950, 'longitude' => 98.7000, 'speed_knots' => 8.7, 'heading' => 135, 'recorded_at' => '2026-05-10 08:10:00', 'recorded_at_label' => '10 Mei 2026, 08.10 WIB'],
                'track' => [[4.1500, 98.6000], [4.0800, 98.6400], [4.0200, 98.6700], [3.9950, 98.7000]],
                'planned_route' => [[4.1500, 98.6000], [3.9000, 98.8000], [3.6000, 99.0000]],
            ],
        ];
    }

    public static function schedules(): array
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

        $ships = collect(self::ships())->keyBy('slug');
        $courses = collect(self::courses())->keyBy('slug');

        return collect($items)->map(function (array $item) use ($ships, $courses) {
            $ship = $ships[$item['ship_slug']];
            $course = $courses[$item['course_slug']];
            $departure = Carbon::parse($item['departure_date']);
            $return = Carbon::parse($item['return_date']);

            return array_merge($item, [
                'ship_name' => $ship['name'],
                'ship_code' => $ship['code'],
                'course_title' => $course['title'],
                'departure_date_label' => self::formatDate($departure),
                'return_date_label' => self::formatDate($return),
                'departure_date_iso' => $departure->toDateString(),
                'return_date_iso' => $return->toDateString(),
            ]);
        })->all();
    }

    public static function formatDate(Carbon $date): string
    {
        $months = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
        return $date->day . ' ' . $months[$date->month] . ' ' . $date->year;
    }

    public static function paginate(array|Collection $items, int $perPage = 6, string $pageName = 'page'): LengthAwarePaginator
    {
        $collection = $items instanceof Collection ? $items : collect($items);
        $page = LengthAwarePaginator::resolveCurrentPage($pageName);
        $total = $collection->count();
        $results = $collection->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator($results, $total, $perPage, $page, [
            'path' => request()->url(),
            'query' => request()->query(),
            'pageName' => $pageName,
        ]);
    }
}
