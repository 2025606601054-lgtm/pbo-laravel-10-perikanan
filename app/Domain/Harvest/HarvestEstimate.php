<?php

namespace App\Domain\Harvest;

use DateTimeImmutable;

/**
 * Hasil estimasi panen (value object).
 */
final class HarvestEstimate
{
    public function __construct(
        public readonly int $umurHari,
        public readonly float $progresPersen,
        public readonly float $bobotSaatIniGram,
        public readonly int $jumlahHidup,
        public readonly float $biomassaSaatIniKg,
        public readonly DateTimeImmutable $tanggalPanen,
        public readonly int $sisaHari,
        public readonly float $biomassaPanenKg,
        public readonly float $pendapatan,
    ) {
    }
}
