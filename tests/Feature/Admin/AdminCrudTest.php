<?php

namespace Tests\Feature\Admin;

use App\Models\HeroSlide;
use App\Models\MaritimeCourse;
use App\Models\Page;
use App\Models\Post;
use App\Models\TrainingShip;
use App\Models\TrainingShipSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    private function uploadedImage(string $name = 'gambar.jpg'): UploadedFile
    {
        // 1x1 valid JPEG bytes (no GD dependency).
        $jpeg = base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQ' .
            'EBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEB' .
            'AQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQ' .
            'EBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAAR' .
            'CAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAA' .
            'AAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAA' .
            'AAAAAAAAAAA/9oADAMBAAIRAxEAPwCwAA//2Q==', true);

        return UploadedFile::fake()->createWithContent($name, $jpeg);
    }

    public function test_admin_can_access_every_sidebar_route(): void
    {
        $admin = User::factory()->admin()->create();

        $routes = [
            'admin.dashboard',
            'admin.posts.index',
            'admin.announcements.index',
            'admin.courses.index',
            'admin.schedules.index',
            'admin.hero-slides.index',
            'admin.pages.index',
            'admin.study-programs.index',
            'admin.facilities.index',
            'admin.training-ships.index',
            'admin.users.index',
        ];

        foreach ($routes as $route) {
            $this->actingAs($admin)->get(route($route))->assertOk();
        }
    }

    public function test_editor_cannot_access_admin_only_modules(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.training-ships.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.hero-slides.index'))->assertForbidden();

        foreach (['admin.posts.index', 'admin.announcements.index', 'admin.courses.index', 'admin.schedules.index'] as $route) {
            $this->actingAs($editor)->get(route($route))->assertOk();
        }
    }

    public function test_post_body_is_saved_as_json_and_shown_on_public_page(): void
    {
        Storage::fake('public');
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->post(route('admin.posts.store'), [
            'title' => 'Pelayaran Perdana Taruna',
            'excerpt' => 'Ringkasan pelayaran perdana.',
            'body_text' => "Paragraf pertama.\n\nParagraf kedua.",
            'image' => $this->uploadedImage('berita.jpg'),
            'author' => 'Humas UMN',
            'published_at' => now()->subDay()->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->where('slug', 'pelayaran-perdana-taruna')->firstOrFail();
        $this->assertSame(['Paragraf pertama.', 'Paragraf kedua.'], $post->body);
        $this->assertSame('berita', $post->tipe);

        $this->get(route('posts.show', $post->slug))
            ->assertOk()
            ->assertSee('Paragraf pertama.')
            ->assertSee('Paragraf kedua.');
    }

    public function test_duplicate_post_slug_is_rejected(): void
    {
        $editor = User::factory()->editor()->create();

        Post::query()->create([
            'title' => 'Berita A', 'slug' => 'berita-sama', 'tipe' => 'berita',
            'excerpt' => 'Ringkasan A', 'body' => ['Isi A'],
            'image' => 'images/news-1.png', 'author' => 'Humas', 'published_at' => now(),
        ]);

        $this->actingAs($editor)->from(route('admin.posts.create'))->post(route('admin.posts.store'), [
            'title' => 'Berita B', 'slug' => 'berita-sama',
            'excerpt' => 'Ringkasan B', 'body_text' => 'Isi B',
            'image' => 'images/news-2.png', 'author' => 'Humas', 'published_at' => now()->format('Y-m-d\TH:i'),
        ])->assertSessionHasErrors('slug');

        $this->assertSame(1, Post::query()->count());
    }

    public function test_schedule_validation_rejects_earlier_return_date_and_zero_quota(): void
    {
        $editor = User::factory()->editor()->create();
        $ship = TrainingShip::query()->create([
            'name' => 'KM Uji', 'slug' => 'km-uji', 'code' => 'UJI-01', 'is_active' => true,
            'planned_route' => [[-6.1, 106.0], [-5.9, 106.2]],
        ]);
        $course = MaritimeCourse::query()->create([
            'title' => 'Navigasi Dasar', 'slug' => 'navigasi-dasar', 'category' => 'Navigasi',
            'description' => 'Deskripsi', 'duration_days' => 3, 'requirements' => 'Sehat',
            'image' => 'images/course-1.png', 'is_active' => true,
        ]);

        $base = [
            'training_ship_id' => $ship->id,
            'maritime_course_id' => $course->id,
            'departure_port' => 'Tanjung Priok',
            'destination' => 'Tanjung Perak',
            'departure_date' => '2026-07-10',
            'return_date' => '2026-07-08',
            'quota' => 0,
            'status' => 'terjadwal',
        ];

        $this->actingAs($editor)->from(route('admin.schedules.create'))
            ->post(route('admin.schedules.store'), $base)
            ->assertSessionHasErrors(['return_date', 'quota']);

        $this->actingAs($editor)->post(route('admin.schedules.store'), array_merge($base, [
            'return_date' => '2026-07-10',
            'quota' => 25,
        ]))->assertRedirect(route('admin.schedules.index'));

        $this->assertDatabaseHas('training_ship_schedules', [
            'destination' => 'Tanjung Perak',
            'quota' => 25,
            'status' => 'terjadwal',
        ]);
    }

    public function test_ship_token_is_stored_only_as_hash_and_plain_token_shown_once(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('admin.training-ships.store'), [
            'name' => 'KM Nusantara',
            'code' => 'KM-NUS-01',
            'planned_route_text' => "-6.1025,105.8850\n-5.8500,106.2000",
            'is_active' => true,
        ])->assertRedirect(route('admin.training-ships.index'));

        $ship = TrainingShip::query()->where('slug', 'km-nusantara')->firstOrFail();
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $ship->token_hash);
        $this->assertSame(64, strlen($ship->token_hash));

        $first = $this->get(route('admin.training-ships.index'));
        $first->assertOk()->assertSee('Token API Baru');
        preg_match('/<code[^>]*>([a-zA-Z0-9]{64})<\/code>/', $first->getContent(), $matches);
        $this->assertNotEmpty($matches);
        $plainToken = $matches[1];
        $this->assertSame(hash('sha256', $plainToken), $ship->token_hash);
        $first->assertDontSee('name="token_hash"', false);

        $this->get(route('admin.training-ships.index'))->assertOk()->assertDontSee($plainToken);

        $oldHash = $ship->token_hash;
        $this->post(route('admin.training-ships.token', $ship))
            ->assertRedirect(route('admin.training-ships.index'));

        $ship->refresh();
        $this->assertNotSame($oldHash, $ship->token_hash);
        $this->get(route('admin.training-ships.index'))->assertOk()->assertSee('Token API Baru');
    }

    public function test_other_admin_modules_can_create_and_update_records(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('admin.hero-slides.store'), [
            'eyebrow' => 'Penerimaan', 'title' => 'Hero Uji', 'description' => 'Deskripsi hero',
            'image' => $this->uploadedImage('hero.jpg'), 'image_alt' => 'Alt',
            'caption_title' => 'Caption', 'caption_sub' => 'Sub',
            'primary_label' => 'Daftar', 'primary_route' => 'home',
            'secondary_label' => 'Profil', 'secondary_route' => 'profile',
            'sort_order' => 1, 'is_active' => true,
        ])->assertRedirect(route('admin.hero-slides.index'));
        $this->assertDatabaseHas('hero_slides', ['title' => 'Hero Uji']);

        $this->post(route('admin.pages.store'), [
            'key' => 'profil-visi-misi', 'title' => 'Profil & Visi Misi',
            'content' => [
                'about' => 'Tentang UMN', 'vision' => 'Visi UMN',
                'missions' => ['Misi satu', 'Misi dua'],
                'values' => [['title' => 'Integritas', 'description' => 'Jujur']],
            ],
        ])->assertRedirect(route('admin.pages.index'));
        $this->assertSame('Visi UMN', Page::query()->where('key', 'profil-visi-misi')->firstOrFail()->content['vision']);

        $this->post(route('admin.study-programs.store'), [
            'code' => 'NTP', 'name' => 'Nautika', 'level' => 'D4',
            'description' => 'Deskripsi', 'accreditation' => 'Unggul', 'sort_order' => 1,
        ])->assertRedirect(route('admin.study-programs.index'));

        $this->post(route('admin.facilities.store'), [
            'name' => 'Simulator', 'description' => 'Deskripsi',
            'icon' => 'bridge', 'image' => $this->uploadedImage('fasilitas.jpg'), 'sort_order' => 1,
        ])->assertRedirect(route('admin.facilities.index'));

        $this->post(route('admin.users.store'), [
            'name' => 'Editor Baru', 'email' => 'editor-baru@maritim.test',
            'role' => 'editor', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::query()->where('email', 'editor-baru@maritim.test')->firstOrFail();
        $this->assertSame('editor', $user->role);
        $this->assertNotSame('rahasia123', $user->password);
        $this->assertDatabaseHas('study_programs', ['code' => 'NTP']);
        $this->assertDatabaseHas('facilities', ['name' => 'Simulator']);
        $this->assertDatabaseHas('hero_slides', ['eyebrow' => 'Penerimaan']);
    }

    public function test_admin_index_pages_paginate_results(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        for ($i = 1; $i <= 12; $i++) {
            HeroSlide::query()->create([
                'eyebrow' => 'E', 'title' => 'Slide '.$i, 'description' => 'D',
                'image' => 'images/hero-1.png', 'image_alt' => 'A',
                'caption_title' => 'C', 'caption_sub' => 'S',
                'primary_label' => 'P', 'primary_route' => 'home',
                'secondary_label' => 'Q', 'secondary_route' => 'profile',
                'sort_order' => $i, 'is_active' => true,
            ]);
        }

        $this->get(route('admin.hero-slides.index'))->assertOk()->assertSee('Slide 1')->assertDontSee('Slide 11');
        $this->get(route('admin.hero-slides.index', ['page' => 2]))->assertOk()->assertSee('Slide 11');
    }
}
