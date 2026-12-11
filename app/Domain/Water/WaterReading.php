<?php

namespace App\Domain\Water;

/**
 * Value object hasil pengukuran kualitas air (immutable).
 */
final class WaterReading
{
    public function __construct(
        public readonly float $ph,
        public readonly float $suhu,
        public readonly float $oksigenTerlarut,
        public readonly float $amonia,
        public readonly ?float $salinitas = null,
    ) {
    }

    /**
     * Ambil nilai berdasarkan kunci parameter baku mutu.
     */
    public function valueOf(string $parameter): ?float
    {
        return match ($parameter) {
            'ph' => $this->ph,
            'suhu' => $this->suhu,
            'do' => $this->oksigenTerlarut,
            'amonia' => $this->amonia,
            'salinitas' => $this->salinitas,
            default => null,
        };
    }
}
