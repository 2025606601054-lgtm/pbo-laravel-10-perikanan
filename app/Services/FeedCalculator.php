<?php

namespace App\Services;

use InvalidArgumentException;

/**
 * Menghitung kebutuhan pakan harian berdasarkan biomassa dan bobot rata-rata ikan.
 */
final class FeedCalculator
{
    /**
     * Batas bobot (gram) => persentase pakan dari biomassa per hari.
     * Semakin besar ikan, semakin kecil persentase pakannya.
     */
    private const FEEDING_RATE = [
        10 => 0.08,
        50 => 0.05,
        200 => 0.035,
    ];

    private const FEEDING_RATE_DEFAULT = 0.025;

    public function persenPakan(float $bobotRataGram): float
    {
        foreach (self::FEEDING_RATE as $batas => $persen) {
            if ($bobotRataGram < $batas) {
                return $persen;
            }
        }

        return self::FEEDING_RATE_DEFAULT;
    }

    public function jenisPakan(float $bobotRataGram): string
    {
        return match (true) {
            $bobotRataGram < 10 => 'Pakan starter (crumble)',
            $bobotRataGram < 50 => 'Pakan pelet 2 mm',
            $bobotRataGram < 200 => 'Pakan pelet 3 mm',
            default => 'Pakan pelet 4 mm (finisher)',
        };
    }

    public function pakanHarianKg(float $biomassaKg, float $bobotRataGram): float
    {
        return round($biomassaKg * $this->persenPakan($bobotRataGram), 2);
    }

    /**
     * Membagi total pakan harian menjadi beberapa sesi yang sama besar.
     *
     * @return list<float>
     */
    public function bagiPerSesi(float $totalKg, int $frekuensi): array
    {
        if ($frekuensi < 1) {
            throw new InvalidArgumentException('Frekuensi pemberian pakan minimal 1 kali.');
        }

        return array_fill(0, $frekuensi, round($totalKg / $frekuensi, 2));
    }
}
