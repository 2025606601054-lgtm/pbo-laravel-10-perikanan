<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Halaman 1-3 harus sama dengan isi file Excel dan dapat dibuka tanpa login.
 */
class TugasBesarPagesTest extends TestCase
{
    public function test_halaman_pemetaan_14_materi_sesuai_excel(): void
    {
        $response = $this->get(route('tugas.pemetaan'));

        $response->assertOk()
            ->assertSee('PEMETAAN 14 MATERI PRAKTIKUM PBO KE DALAM LARAVEL')
            ->assertSee('Target Pengerjaan & Bukti Commit GitHub')
            ->assertSee('Pengenalan PBO dan Laravel')
            ->assertSee('Static, Final, dan Trait')
            ->assertSee('Min. 4 entitas CRUD + fitur pembeda')
            ->assertSee('Siap demo & Live Challenge');

        $this->assertCount(14, config('tugas_besar.pemetaan.baris'));
    }

    public function test_halaman_penilaian_dan_ringkasan_sesuai_excel(): void
    {
        $this->get(route('tugas.penilaian'))
            ->assertOk()
            ->assertSee('SISTEM PENILAIAN & DISTRIBUSI 37 KELOMPOK TEMA')
            ->assertSee('Penerapan materi PBO 1–14')
            ->assertSee('25%')
            ->assertSee('Live Challenge dosen')
            ->assertSee('Kelompok 6 – Logistik, B2B & Utilitas')
            ->assertSee('Total Keseluruhan')
            ->assertSee('TOTAL NILAI')
            ->assertSee('100%')
            ->assertSee('Standar kelulusan: seluruh checklist wajib terpenuhi');
    }

    public function test_bobot_penilaian_berjumlah_100_persen(): void
    {
        $total = array_sum(array_column(config('tugas_besar.penilaian.komponen'), 1));

        $this->assertEqualsWithDelta(1.0, $total, 0.0001);
    }

    public function test_halaman_proyek_nomor_10_gustave_dewangga(): void
    {
        $this->get(route('tugas.profil'))
            ->assertOk()
            ->assertSee('GUSTAVE DEWANGGA')
            ->assertSee('Sistem Manajemen Tambak & Budidaya Perikanan')
            ->assertSee('pbo-laravel-10-perikanan')
            ->assertSee('AquaculturePond (Abstract) -> FreshwaterPond, BrackishPond; WaterQualityInterface');
    }
}
