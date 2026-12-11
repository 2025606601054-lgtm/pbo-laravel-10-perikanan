<?php

namespace Tests\Unit;

use App\Domain\Harvest\CycleSnapshot;
use App\Services\HarvestEstimator;
use App\Support\Format;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class HarvestEstimatorTest extends TestCase
{
    private function snapshot(): CycleSnapshot
    {
        return new CycleSnapshot(
            jumlahTebar: 10000,
            bobotAwalGram: 10,
            targetBobotGram: 500,
            targetSurvivalRate: 80,
            masaPemeliharaanHari: 100,
            tanggalTebar: new DateTimeImmutable('2026-01-01'),
            hargaJualPerKg: 30000,
        );
    }

    public function test_estimasi_di_tengah_siklus(): void
    {
        $hasil = (new HarvestEstimator())->estimate($this->snapshot(), new DateTimeImmutable('2026-02-20'));

        $this->assertSame(50, $hasil->umurHari);
        $this->assertSame(50.0, $hasil->progresPersen);
        $this->assertSame(255.0, $hasil->bobotSaatIniGram);
        $this->assertSame(9000, $hasil->jumlahHidup);
        $this->assertSame(50, $hasil->sisaHari);
        $this->assertSame('2026-04-11', $hasil->tanggalPanen->format('Y-m-d'));
    }

    public function test_estimasi_panen_akhir_dan_pendapatan(): void
    {
        $hasil = (new HarvestEstimator())->estimate($this->snapshot(), new DateTimeImmutable('2026-01-01'));

        // 10.000 ekor x 80% x 500 g = 4.000 kg
        $this->assertSame(4000.0, $hasil->biomassaPanenKg);
        $this->assertSame(120000000.0, $hasil->pendapatan);
    }

    public function test_progres_tidak_melebihi_100_persen(): void
    {
        $hasil = (new HarvestEstimator())->estimate($this->snapshot(), new DateTimeImmutable('2027-01-01'));

        $this->assertSame(100.0, $hasil->progresPersen);
        $this->assertSame(500.0, $hasil->bobotSaatIniGram);
        $this->assertSame(0, $hasil->sisaHari);
    }

    public function test_format_helper_statis_dari_trait(): void
    {
        $this->assertSame('Rp 1.500.000', Format::rupiah(1500000));
        $this->assertSame('12,50 kg', Format::kg(12.5));
        $this->assertSame('-', Format::tanggal(null));
    }
}
