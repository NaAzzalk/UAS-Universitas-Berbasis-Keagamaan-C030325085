<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_halaman_login_tampil_dan_login_aktif_berhasil(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke Akun Anda');

        $response = $this->post('/login', [
            'email' => 'superadmin@uia.ac.id',
            'password' => env('SEED_SUPER_ADMIN_PASSWORD', 'UiaAdmin#2026!'),
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
    }

    public function test_login_gagal_dengan_kata_sandi_salah(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => 'superadmin@uia.ac.id',
            'password' => 'SalahTotal123!',
        ]);

        $response->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_akun_nonaktif_ditolak(): void
    {
        $editor = User::query()->where('email', 'editor@uia.ac.id')->firstOrFail();
        $editor->update(['is_active' => false]);

        $response = $this->from('/login')->post('/login', [
            'email' => $editor->email,
            'password' => env('SEED_EDITOR_PASSWORD', 'UiaEditor#2026!'),
        ]);

        $response->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_dan_user_tanpa_role_ditolak_masuk_admin(): void
    {
        // Guest diarahkan ke login
        $this->get('/admin')->assertRedirect('/login');

        // User tanpa role ditolak HTTP 403 berbahasa Indonesia
        $regular = User::query()->where('email', 'pengguna@uia.ac.id')->firstOrFail();
        $this->actingAs($regular)
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Akses Ditolak');
    }

    public function test_user_yang_dinonaktifkan_saat_sesi_aktif_otomatis_logout(): void
    {
        $editor = User::query()->where('email', 'editor@uia.ac.id')->firstOrFail();
        $editor->update(['is_active' => false]);

        $response = $this->actingAs($editor)->get('/admin');
        $response->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $admin = User::query()->where('email', 'superadmin@uia.ac.id')->firstOrFail();

        $this->actingAs($admin)
            ->post('/logout')
            ->assertRedirect('/');

        $this->assertGuest();
    }
}
