<?php

namespace Tests\Feature;

use App\Models\Pond;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PondCrudTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'kode' => 'k-99',
            'nama' => 'Kolam Uji',
            'jenis' => 'air_tawar',
            'luas_m2' => 250,
            'kedalaman_m' => 1.5,
            'lokasi' => 'Blok A',
            'status' => 'aktif',
        ], $override);
    }

    private function pond(array $override = []): Pond
    {
        return Pond::create(array_merge($this->payload(['kode' => 'K-01']), $override));
    }

    public function test_operator_dapat_menambah_kolam(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('kolam.store'), $this->payload())
            ->assertRedirect(route('kolam.index'));

        $this->assertDatabaseHas('ponds', ['kode' => 'K-99', 'nama' => 'Kolam Uji']);
    }

    public function test_validasi_menolak_input_kosong_dan_tidak_valid(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('kolam.store'), ['jenis' => 'air_laut', 'luas_m2' => -5])
            ->assertSessionHasErrors(['kode', 'nama', 'jenis', 'luas_m2', 'kedalaman_m', 'status']);

        $this->assertDatabaseCount('ponds', 0);
    }

    public function test_kode_kolam_harus_unik(): void
    {
        $this->pond(['kode' => 'K-99']);

        $this->actingAs(User::factory()->create())
            ->post(route('kolam.store'), $this->payload(['kode' => 'K-99']))
            ->assertSessionHasErrors('kode');
    }

    public function test_pencarian_dan_filter_jenis(): void
    {
        $this->pond(['kode' => 'K-01', 'nama' => 'Kolam Nila Satu']);
        $this->pond(['kode' => 'T-01', 'nama' => 'Tambak Vaname', 'jenis' => 'air_payau']);

        $user = User::factory()->create();

        $this->actingAs($user)->get(route('kolam.index', ['q' => 'Nila']))
            ->assertOk()->assertSee('Kolam Nila Satu')->assertDontSee('Tambak Vaname');

        $this->actingAs($user)->get(route('kolam.index', ['jenis' => 'air_payau']))
            ->assertOk()->assertSee('Tambak Vaname')->assertDontSee('Kolam Nila Satu');
    }

    public function test_operator_tidak_boleh_menghapus_kolam(): void
    {
        $pond = $this->pond();

        $this->actingAs(User::factory()->create())
            ->delete(route('kolam.destroy', $pond))
            ->assertForbidden();

        $this->assertDatabaseHas('ponds', ['id' => $pond->id]);
    }

    public function test_admin_dapat_menghapus_kolam(): void
    {
        $pond = $this->pond();

        $this->actingAs(User::factory()->admin()->create())
            ->delete(route('kolam.destroy', $pond))
            ->assertRedirect(route('kolam.index'));

        $this->assertDatabaseMissing('ponds', ['id' => $pond->id]);
    }

    public function test_detail_kolam_menampilkan_baku_mutu_dari_objek_domain(): void
    {
        $pond = $this->pond();

        $this->actingAs(User::factory()->create())
            ->get(route('kolam.show', $pond))
            ->assertOk()
            ->assertSee('Baku Mutu Air')
            ->assertSee('FreshwaterPond');
    }
}
