<?php

namespace App\Domain\Water;

/**
 * Hasil evaluasi kualitas air: status keseluruhan + daftar masalah.
 */
final class WaterEvaluation
{
    public const BAIK = 'baik';
    public const WASPADA = 'waspada';
    public const BURUK = 'buruk';

    /**
     * @param  list<string>  $masalah
     */
    public function __construct(
        private readonly string $status,
        private readonly array $masalah = [],
    ) {
    }

    public function status(): string
    {
        return $this->status;
    }

    /**
     * @return list<string>
     */
    public function masalah(): array
    {
        return $this->masalah;
    }

    public function isBaik(): bool
    {
        return $this->status === self::BAIK;
    }

    public function ringkasan(): string
    {
        return $this->masalah === [] ? 'Seluruh parameter sesuai baku mutu.' : implode('; ', $this->masalah);
    }
}
