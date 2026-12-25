<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\MaritimeCourse;
use App\Models\Page;
use App\Models\Post;
use App\Models\TrainingShip;
use App\Models\TrainingShipSchedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_database_content_and_hide_past_schedules_from_home(): void
    {
        Page::query()->create([
            'key' => 'sambutan-pimpinan', 'title' => 'Sambutan Pimpinan',
            'content' => [
                'name' => 'Rektor UMN', 'role' => 'Rektor',
                'photo' => 'images/leader.jpg', 'quote' => 'Kutipan khas dari database',
                'message' => 'Pesan sambutan dari database',
            ],
        ]);
        Page::query()->create([
            'key' => 'profil-visi-misi', 'title' => 'Profil & Visi Misi',
            'content' => [
                'about' => 'Tentang kampus', 'vision' => 'Visi dari database',
                'missions' => ['Misi dari database'],
                'values' => [['title' => 'Integritas', 'description' => 'Jujur']],
            ],
        ]);
        HeroSlide::query()->create([
            'eyebrow' => 'Slide DB', 'title' => 'Hero Dari Database', 'description' => 'Deskripsi',
            'image' => 'images/hero-1.png', 'image_alt' => 'Alt',
            'caption_title' => 'Kapal', 'caption_sub' => 'Sub',
            'primary_label' => 'Lihat', 'primary_route' => 'courses.index',
            'secondary_label' => 'Jadwal', 'secondary_route' => 'schedules.index',
            'sort_order' => 1, 'is_active' => true,
        ]);
        Post::query()->create([
            'title' => 'Berita Dari Database', 'slug' => 'berita-dari-database', 'tipe' => 'berita',
            'excerpt' => 'Ringkasan berita DB', 'body' => ['Isi berita dari database'],
            'image' => 'images/news-1.png', 'author' => 'Humas', 'published_at' => now()->subDay(),
        ]);
        $course = MaritimeCourse::query()->create([
            'title' => 'Pelatihan Dari Database', 'slug' => 'pelatihan-dari-database',
            'category' => 'Keselamatan', 'description' => 'Deskripsi', 'duration_days' => 5,
            'requirements' => 'Sehat', 'image' => 'images/course-1.png',
            'is_featured' => true, 'is_active' => true,
        ]);
        $ship = TrainingShip::query()->create([
            'name' => 'KM Database', 'slug' => 'km-database', 'code' => 'DB-01', 'is_active' => true,
            'planned_route' => [[-6.1, 106.0], [-5.9, 106.2]],
            'token_hash' => hash('sha256', 'token-dummy'),
        ]);

        TrainingShipSchedule::query()->create([
            'training_ship_id' => $ship->id, 'maritime_course_id' => $course->id,
            'departure_port' => 'Tanjung Priok', 'destination' => 'Tanjung Perak',
            'departure_date' => now()->addDays(5), 'return_date' => now()->addDays(10),
            'quota' => 30, 'status' => 'terjadwal',
        ]);
        TrainingShipSchedule::query()->create([
            'training_ship_id' => $ship->id, 'maritime_course_id' => $course->id,
            'departure_port' => 'Belawan', 'destination' => 'Batam',
            'departure_date' => now()->subDays(10), 'return_date' => now()->subDays(5),
            'quota' => 30, 'status' => 'selesai',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Hero Dari Database')
            ->assertSee('Kutipan khas dari database')
            ->assertSee('Berita Dari Database')
            ->assertSee('Pelatihan Dari Database')
            ->assertSee('Tanjung Perak')
            ->assertDontSee('Belawan');

        $this->get(route('profile'))->assertOk()->assertSee('Visi dari database');
        $this->get(route('courses.index'))->assertOk()->assertSee('Pelatihan Dari Database');
        $this->get(route('schedules.index'))->assertOk()->assertSee('Tanjung Perak')->assertSee('Belawan');
    }

    public function test_tracking_page_loads_ship_positions_from_api(): void
    {
        TrainingShip::query()->create([
            'name' => 'KM API', 'slug' => 'km-api', 'code' => 'API-01', 'is_active' => true,
            'planned_route' => [[-6.1, 106.0], [-5.9, 106.2]],
        ]);

        $response = $this->get(route('tracking.index'));

        $response->assertOk()
            ->assertSee(route('api.ships.positions.latest'), false)
            ->assertSee('Pembaruan otomatis tiap 10 detik')
            ->assertDontSee('Data contoh posisi kapal');
    }

    public function test_course_search_is_case_insensitive_and_keeps_category_filter(): void
    {
        MaritimeCourse::query()->create([
            'title' => 'Basic Safety Training', 'slug' => 'basic-safety-training',
            'category' => 'Keselamatan', 'description' => 'Pelatihan dasar keselamatan.',
            'duration_days' => 5, 'requirements' => 'Sehat', 'image' => 'images/course-1.png',
            'is_featured' => false, 'is_active' => true,
        ]);
        MaritimeCourse::query()->create([
            'title' => 'Navigasi Radar', 'slug' => 'navigasi-radar',
            'category' => 'Navigasi', 'description' => 'Pelatihan radar.',
            'duration_days' => 3, 'requirements' => 'Sehat', 'image' => 'images/course-2.png',
            'is_featured' => false, 'is_active' => true,
        ]);

        $this->get(route('courses.index', ['q' => 'safety']))
            ->assertOk()
            ->assertSee('Basic Safety Training')
            ->assertDontSee('Navigasi Radar');

        $this->get(route('courses.index', ['q' => 'RADAR', 'kategori' => 'Navigasi']))
            ->assertOk()
            ->assertSee('Navigasi Radar')
            ->assertDontSee('Basic Safety Training');
    }

    public function test_post_search_is_case_insensitive_and_keeps_category_filter(): void
    {
        Post::query()->create([
            'title' => 'Pengumuman Beasiswa Laut', 'slug' => 'pengumuman-beasiswa-laut', 'tipe' => 'pengumuman',
            'excerpt' => 'Info beasiswa', 'body' => ['Isi'], 'image' => 'images/news-1.png',
            'author' => 'Humas', 'published_at' => now()->subDay(),
        ]);
        Post::query()->create([
            'title' => 'Berita Kunjungan Industri', 'slug' => 'berita-kunjungan-industri', 'tipe' => 'berita',
            'excerpt' => 'Kunjungan ke pelabuhan', 'body' => ['Isi'], 'image' => 'images/news-2.png',
            'author' => 'Humas', 'published_at' => now()->subDay(),
        ]);

        $this->get(route('posts.index', ['q' => 'beasiswa']))
            ->assertOk()
            ->assertSee('Pengumuman Beasiswa Laut')
            ->assertDontSee('Berita Kunjungan Industri');

        $this->get(route('posts.index', ['q' => 'KUNJUNGAN', 'kategori' => 'Berita']))
            ->assertOk()
            ->assertSee('Berita Kunjungan Industri')
            ->assertDontSee('Pengumuman Beasiswa Laut');
    }
}
