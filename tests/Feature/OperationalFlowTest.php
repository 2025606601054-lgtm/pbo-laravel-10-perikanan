<?php

namespace Tests\Feature;

use App\Models\CultivationCycle;
use App\Models\FeedingSchedule;
use App\Models\FishSeed;
use App\Models\Pond;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OperationalFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
    }

    private function pond(array $o = []): Pond
    {
        return Pond::create(array_merge([
            'kode' => 'K-01', 'nama' => 'Kolam 1', 'jenis' => 'air_tawar',
            'luas_m2' => 100, 'kedalaman_m' => 1, 'status' => 'aktif',
        ], $o));
    }

    private function seed_(array $o = []): FishSeed
    {
        return FishSeed::create(array_merge([
            'nama' => 'Nila', 'jenis_air' => 'air_tawar', 'harga_per_ekor' => 300,
            'masa_pemeliharaan_hari' => 120, 'target_bobot_panen_g' => 500,
            'target_survival_rate' => 80, 'target_fcr' => 1.3,
        ], $o));
    }

    private function tebarPayload(Pond $pond, FishSeed $seed, array $o = []): array
    {
        return array_merge([
            'pond_id' => $pond->id, 'fish_seed_id' => $seed->id,
            'tanggal_tebar' => now()->subDays(10)->toDateString(),
            'jumlah_tebar' => 1000, 'bobot_awal_g' => 5, 'harga_jual_per_kg' => 30000,
        ], $o);
    }

    private function siklusPanen(Pond $pond, FishSeed $seed, float $hasil = 100): CultivationCycle
    {
        return CultivationCycle::create([
            'kode' => 'SK-TEST-001', 'pond_id' => $pond->id, 'fish_seed_id' => $seed->id,
            'tanggal_tebar' => now()->subDays(120), 'jumlah_tebar' => 1000, 'bobot_awal_g' => 5,
            'harga_jual_per_kg' => 30000, 'status' => 'panen',
            'tanggal_panen' => now()->subDay(), 'hasil_panen_kg' => $hasil,
        ]);
    }

    public function test_penebaran_benih_berhasil(): void
    {
        $pond = $this->pond();
        $seed = $this->seed_();

        $this->actingAs($this->user)->post(route('siklus.store'), $this->tebarPayload($pond, $seed))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('cultivation_cycles', ['pond_id' => $pond->id, 'status' => 'aktif', 'jumlah_tebar' => 1000]);
    }

    public function test_kolam_yang_sedang_dipakai_ditolak(): void
    {
        $pond = $this->pond();
        $seed = $this->seed_();

        $this->actingAs($this->user)->post(route('siklus.store'), $this->tebarPayload($pond, $seed));
        $this->actingAs($this->user)->post(route('siklus.store'), $this->tebarPayload($pond, $seed))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('cultivation_cycles', 1);
    }

    public function test_jumlah_tebar_melebihi_kapasitas_ditolak(): void
    {
        // volume 100 m3 x 50 ekor/m3 = 5.000 ekor
        $this->actingAs($this->user)
            ->post(route('siklus.store'), $this->tebarPayload($this->pond(), $this->seed_(), ['jumlah_tebar' => 6000]))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('cultivation_cycles', 0);
    }

    public function test_benih_air_payau_tidak_boleh_ditebar_di_kolam_air_tawar(): void
    {
        $this->actingAs($this->user)
            ->post(route('siklus.store'), $this->tebarPayload($this->pond(), $this->seed_(['nama' => 'Vaname', 'jenis_air' => 'air_payau'])))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('cultivation_cycles', 0);
    }

    public function test_pencatatan_panen_menutup_siklus(): void
    {
        $this->actingAs($this->user)->post(route('siklus.store'), $this->tebarPayload($this->pond(), $this->seed_()));
        $cycle = CultivationCycle::first();

        $this->actingAs($this->user)->post(route('siklus.panen', $cycle), [
            'tanggal_panen' => now()->toDateString(), 'hasil_panen_kg' => 350, 'harga_jual_per_kg' => 31000,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('cultivation_cycles', ['id' => $cycle->id, 'status' => 'panen', 'hasil_panen_kg' => 350]);
    }

    public function test_distribusi_tidak_boleh_melebihi_stok_panen(): void
    {
        $cycle = $this->siklusPanen($this->pond(), $this->seed_(), 100);

        $data = ['cultivation_cycle_id' => $cycle->id, 'tujuan' => 'Pasar A', 'tanggal_kirim' => now()->toDateString(),
            'jumlah_kg' => 60, 'harga_per_kg' => 30000, 'status' => 'dijadwalkan'];

        $this->actingAs($this->user)->post(route('distribusi.store'), $data)->assertSessionHasNoErrors();
        $this->actingAs($this->user)->post(route('distribusi.store'), array_merge($data, ['tujuan' => 'Pasar B', 'jumlah_kg' => 50]))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('distributions', 1);
    }

    public function test_kualitas_air_dievaluasi_otomatis_dari_baku_mutu_kolam(): void
    {
        $pond = $this->pond();

        $this->actingAs($this->user)->post(route('kualitas-air.store'), [
            'pond_id' => $pond->id, 'tanggal_ukur' => now()->format('Y-m-d\TH:i'),
            'ph' => 6.2, 'suhu' => 28, 'oksigen_terlarut' => 5, 'amonia' => 0.02,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('water_qualities', ['pond_id' => $pond->id, 'status' => 'waspada']);
    }

    public function test_salinitas_wajib_untuk_kolam_air_payau(): void
    {
        $pond = $this->pond(['kode' => 'T-01', 'jenis' => 'air_payau']);

        $this->actingAs($this->user)->post(route('kualitas-air.store'), [
            'pond_id' => $pond->id, 'tanggal_ukur' => now()->format('Y-m-d\TH:i'),
            'ph' => 8, 'suhu' => 30, 'oksigen_terlarut' => 5, 'amonia' => 0.02,
        ])->assertSessionHasErrors('salinitas');
    }

    public function test_jadwal_pakan_otomatis_dibuat_sekali_per_hari(): void
    {
        $this->actingAs($this->user)->post(route('siklus.store'), $this->tebarPayload($this->pond(), $this->seed_()));
        $cycle = CultivationCycle::first();

        $this->actingAs($this->user)->post(route('siklus.generate-pakan', $cycle))->assertSessionHas('success');
        $this->assertSame(3, FeedingSchedule::count());

        $this->actingAs($this->user)->post(route('siklus.generate-pakan', $cycle))->assertSessionHas('error');
        $this->assertSame(3, FeedingSchedule::count());
    }

    public function test_laporan_dapat_dibuka_dan_diunduh_csv(): void
    {
        $this->siklusPanen($this->pond(), $this->seed_(), 100);

        $this->actingAs($this->user)->get(route('laporan.index'))->assertOk()->assertSee('Laporan Budidaya Perikanan');
        $this->actingAs($this->user)->get(route('laporan.csv'))->assertOk();
    }
}
