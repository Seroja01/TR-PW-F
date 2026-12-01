<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_login_saat_buka_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_tamu_tidak_bisa_akses_halaman_pengelolaan_data(): void
    {
        foreach (['/books', '/members', '/categories', '/loans', '/reports'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_halaman_login_bisa_dibuka(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_login_berhasil_dengan_akun_benar(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->post('/login', [
            'email'    => $user->email,
            'password' => 'rahasia123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->from('/login')->post('/login', [
            'email'    => $user->email,
            'password' => 'salah',
        ])->assertRedirect('/login')
          ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_gagal_jika_form_kosong(): void
    {
        $this->post('/login', [])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_akun_admin_dari_seeder_bisa_login(): void
    {
        // Menjalankan seeder, termasuk UserSeeder, lalu cek akun di README benar-benar bisa dipakai login.
        $this->seed();

        $this->post('/login', [
            'email'    => 'admin@perpustakaan.com',
            'password' => 'admin12345',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_akun_admin_tes_dari_seeder_bisa_login(): void
    {
        $this->seed();

        $this->post('/login', [
            'email'    => 'admin@gmail.com',
            'password' => '12345678',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }

    public function test_logout_berhasil(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_user_yang_sudah_login_tidak_bisa_buka_halaman_login(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/login')
            ->assertRedirect();
    }
}
