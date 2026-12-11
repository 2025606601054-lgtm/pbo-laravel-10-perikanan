<?php

namespace Tests\Unit;

use App\Services\FeedCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class FeedCalculatorTest extends TestCase
{
    public function test_persentase_pakan_turun_seiring_bobot_naik(): void
    {
        $kalkulator = new FeedCalculator();

        $this->assertSame(0.08, $kalkulator->persenPakan(5));
        $this->assertSame(0.05, $kalkulator->persenPakan(30));
        $this->assertSame(0.035, $kalkulator->persenPakan(100));
        $this->assertSame(0.025, $kalkulator->persenPakan(400));
    }

    public function test_pakan_harian_dan_pembagian_sesi(): void
    {
        $kalkulator = new FeedCalculator();

        $this->assertSame(50.0, $kalkulator->pakanHarianKg(1000, 30));
        $this->assertSame([10.0, 10.0, 10.0], $kalkulator->bagiPerSesi(30, 3));
    }

    public function test_frekuensi_nol_ditolak(): void
    {
        $this->expectException(InvalidArgumentException::class);

        (new FeedCalculator())->bagiPerSesi(10, 0);
    }
}
