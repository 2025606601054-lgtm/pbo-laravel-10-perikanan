<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('kolam.index'))->assertRedirect(route('login'));
    }

    public function test_login_berhasil_dengan_kredensial_benar(): void
    {
        $user = User::factory()->create(['email' => 'andi@tambak.test']);

        $this->post(route('login.attempt'), ['email' => 'andi@tambak.test', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        User::factory()->create(['email' => 'andi@tambak.test']);

        $this->from(route('login'))
            ->post(route('login.attempt'), ['email' => 'andi@tambak.test', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_mengeluarkan_pengguna(): void
    {
        $this->actingAs(User::factory()->create())->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_dashboard_tampil_dengan_data_seeder(): void
    {
        $this->seed();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Estimasi Panen Terdekat')
            ->assertSee('Peringatan Kualitas Air');
    }
}
