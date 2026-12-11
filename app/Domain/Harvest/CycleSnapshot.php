<?php

namespace App\Domain\Harvest;

use DateTimeInterface;

/**
 * Potret data siklus budidaya yang dibutuhkan untuk estimasi (value object).
 */
final class CycleSnapshot
{
    public function __construct(
        public readonly int $jumlahTebar,
        public readonly float $bobotAwalGram,
        public readonly float $targetBobotGram,
        public readonly float $targetSurvivalRate,
        public readonly int $masaPemeliharaanHari,
        public readonly DateTimeInterface $tanggalTebar,
        public readonly float $hargaJualPerKg,
    ) {
    }
}
