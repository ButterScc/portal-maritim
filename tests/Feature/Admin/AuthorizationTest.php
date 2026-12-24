<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_dashboard(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect('/admin/login');
    }

    public function test_editor_receives_403_when_accessing_user_management(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get('/admin/pengguna');

        $response->assertForbidden();
    }

    public function test_editor_receives_403_when_accessing_ship_management(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get('/admin/kapal-latih');

        $response->assertForbidden();
    }

    public function test_editor_can_access_dashboard(): void
    {
        $editor = User::factory()->editor()->create();

        $response = $this->actingAs($editor)->get('/admin');

        $response->assertOk();
        $response->assertSee('Ringkasan Portal Maritim');
    }

    public function test_editor_can_access_allowed_modules_and_not_admin_only_modules_menu(): void
    {
        $editor = User::factory()->editor()->create();

        $this->actingAs($editor)->get('/admin/berita')->assertOk();
        $this->actingAs($editor)->get('/admin/pengumuman')->assertOk();
        $this->actingAs($editor)->get('/admin/pelatihan-bahari')->assertOk();
        $this->actingAs($editor)->get('/admin/jadwal-kapal-latih')->assertOk();

        $dashboard = $this->actingAs($editor)->get('/admin');
        $dashboard->assertOk();
        $dashboard->assertDontSee(route('admin.users.index'), false);
        $dashboard->assertDontSee(route('admin.training-ships.index'), false);
        $dashboard->assertDontSee(route('admin.hero-slides.index'), false);
    }

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get('/admin/pengguna');

        $response->assertOk();
        $response->assertSee('Manajemen Pengguna');
    }
}
