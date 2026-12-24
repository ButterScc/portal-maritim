<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\MaritimeCourse;
use App\Models\Page;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::query()->firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'role' => 'admin', 'password' => 'password']
        );
    }

    private function validImage(string $name = 'gambar.jpg'): UploadedFile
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

    private function oversizedImage(string $name = 'besar.jpg'): UploadedFile
    {
        // Create a file just over 2 MB; validation checks size before image content.
        $content = str_repeat('a', 2049 * 1024);

        return UploadedFile::fake()->createWithContent($name, $content);
    }

    private function heroPayload(array $overrides = []): array
    {
        return array_merge([
            'eyebrow' => 'Eyebrow',
            'title' => 'Judul Slide',
            'description' => 'Deskripsi slide',
            'image_alt' => 'Alt gambar',
            'caption_title' => 'Caption',
            'caption_sub' => 'Sub',
            'primary_label' => 'Utama',
            'primary_route' => 'home',
            'secondary_label' => 'Kedua',
            'secondary_route' => 'profile',
            'sort_order' => 1,
            'is_active' => '1',
        ], $overrides);
    }

    public function test_admin_can_upload_valid_image_for_hero_slide(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $response = $this->actingAs($this->admin())->post(route('admin.hero-slides.store'), $this->heroPayload([
            'image' => $this->validImage('slide.jpg'),
        ]));

        $response->assertRedirect(route('admin.hero-slides.index'));

        $slide = HeroSlide::query()->firstOrFail();
        $this->assertNotSame('images/hero-1.png', $slide->image);
        $this->assertStringStartsWith('hero-slides/', $slide->image);
        Storage::disk('public')->assertExists($slide->image);
        $this->assertStringContainsString('/storage/', (string) $slide->image_url);
    }

    public function test_non_image_file_is_rejected(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $response = $this->from(route('admin.hero-slides.index'))->actingAs($this->admin())->post(route('admin.hero-slides.store'), $this->heroPayload([
            'image' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
        ]));

        $response->assertRedirect(route('admin.hero-slides.index'));
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('hero_slides', 0);
    }

    public function test_image_larger_than_two_mb_is_rejected(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $response = $this->from(route('admin.hero-slides.index'))->actingAs($this->admin())->post(route('admin.hero-slides.store'), $this->heroPayload([
            'image' => $this->oversizedImage('besar.jpg'),
        ]));

        $response->assertRedirect(route('admin.hero-slides.index'));
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseCount('hero_slides', 0);
    }

    public function test_replacing_and_deleting_slide_removes_old_stored_image(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $oldPath = UploadedFile::fake()->createWithContent('lama.jpg', base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQ' .
            'EBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEB' .
            'AQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQ' .
            'EBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAAR' .
            'CAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAA' .
            'AAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAA' .
            'AAAAAAAAAAA/9oADAMBAAIRAxEAPwCwAA//2Q==', true))->store('hero-slides', 'public');
        $slide = HeroSlide::query()->create([
            'eyebrow' => 'Eyebrow',
            'title' => 'Judul',
            'description' => 'Deskripsi',
            'image' => $oldPath,
            'image_alt' => 'Alt',
            'caption_title' => 'Caption',
            'caption_sub' => 'Sub',
            'primary_label' => 'Utama',
            'primary_route' => 'home',
            'secondary_label' => 'Kedua',
            'secondary_route' => 'profile',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Storage::disk('public')->assertExists($oldPath);

        $response = $this->actingAs($this->admin())->put(route('admin.hero-slides.update', $slide), $this->heroPayload([
            'title' => 'Judul Baru',
            'image' => $this->validImage('baru.jpg'),
        ]));

        $response->assertRedirect(route('admin.hero-slides.index'));

        $slide->refresh();
        $this->assertSame('Judul Baru', $slide->title);
        $this->assertNotSame($oldPath, $slide->image);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($slide->image);

        $newPath = $slide->image;
        $this->actingAs($this->admin())->delete(route('admin.hero-slides.destroy', $slide))
            ->assertRedirect(route('admin.hero-slides.index'));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_legacy_image_path_still_resolves_to_public_asset_url(): void
    {
        $slide = new HeroSlide(['image' => 'images/hero-1.png']);

        $this->assertSame(asset('images/hero-1.png'), $slide->image_url);
    }

    public function test_post_course_and_facility_can_upload_images(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Berita Uji',
            'slug' => 'berita-uji',
            'excerpt' => 'Ringkasan',
            'body_text' => "Paragraf satu",
            'author' => 'Humas',
            'image' => $this->validImage('berita.jpg'),
            'published_at' => now()->format('Y-m-d\TH:i'),
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::query()->firstOrFail();
        $this->assertStringStartsWith('posts/', $post->image);
        Storage::disk('public')->assertExists($post->image);

        $this->actingAs($admin)->post(route('admin.courses.store'), [
            'title' => 'Pelatihan Uji',
            'slug' => 'pelatihan-uji',
            'category' => 'Keselamatan',
            'description' => 'Deskripsi',
            'duration_days' => 3,
            'requirements' => 'Sehat',
            'image' => $this->validImage('course.jpg'),
            'is_featured' => '1',
            'is_active' => '1',
        ])->assertRedirect(route('admin.courses.index'));

        $course = MaritimeCourse::query()->firstOrFail();
        $this->assertStringStartsWith('courses/', $course->image);
        Storage::disk('public')->assertExists($course->image);

        $this->actingAs($admin)->post(route('admin.facilities.store'), [
            'name' => 'Fasilitas Uji',
            'description' => 'Deskripsi',
            'icon' => 'ship',
            'sort_order' => 1,
            'image' => $this->validImage('fasilitas.jpg'),
        ])->assertRedirect(route('admin.facilities.index'));

        $facility = Facility::query()->firstOrFail();
        $this->assertStringStartsWith('facilities/', $facility->image);
        Storage::disk('public')->assertExists($facility->image);
    }

    public function test_sambutan_photo_can_be_uploaded_and_old_stored_file_is_replaced(): void
    {
        config(['filesystems.default' => 'public']);
        Storage::fake('public');

        $oldPath = UploadedFile::fake()->createWithContent('pimpinan-lama.jpg', base64_decode('/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAEBAQEBAQEBAQEBAQEBAQEBAQEBAQ' .
            'EBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEB' .
            'AQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/2wBDAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQ' .
            'EBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQH/wAAR' .
            'CAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAv/xAAUEAEAAAAAA' .
            'AAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAA' .
            'AAAAAAAAAAA/9oADAMBAAIRAxEAPwCwAA//2Q==', true))->store('pages', 'public');
        Page::query()->create([
            'key' => 'sambutan-pimpinan',
            'title' => 'Sambutan Pimpinan',
            'content' => [
                'name' => 'Nama Lama',
                'role' => 'Rektor',
                'photo' => $oldPath,
                'quote' => 'Kutipan',
                'message' => 'Pesan',
            ],
        ]);

        $response = $this->actingAs($this->admin())->put(route('admin.pages.update', 'sambutan-pimpinan'), [
            'key' => 'sambutan-pimpinan',
            'title' => 'Sambutan Pimpinan',
            'content' => [
                'name' => 'Nama Baru',
                'role' => 'Rektor',
                'photo' => $this->validImage('pimpinan-baru.jpg'),
                'quote' => 'Kutipan',
                'message' => 'Pesan',
            ],
        ]);

        $response->assertRedirect(route('admin.pages.index'));

        $page = Page::query()->where('key', 'sambutan-pimpinan')->firstOrFail();
        $this->assertSame('Nama Baru', $page->content['name']);
        $this->assertNotSame($oldPath, $page->content['photo']);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($page->content['photo']);
    }
}
