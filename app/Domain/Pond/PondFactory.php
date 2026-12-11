<?php

namespace App\Domain\Pond;

use App\Exceptions\InvalidPondDataException;

/**
 * Factory statis pembuat objek domain kolam berdasarkan jenis air.
 */
final class PondFactory
{
    public const AIR_TAWAR = 'air_tawar';

    public const AIR_PAYAU = 'air_payau';

    private function __construct()
    {
    }

    public static function make(string $jenisAir, string $kode, string $nama, float $luasM2, float $kedalamanM): AquaculturePond
    {
        return match ($jenisAir) {
            self::AIR_TAWAR => new FreshwaterPond($kode, $nama, $luasM2, $kedalamanM),
            self::AIR_PAYAU => new BrackishPond($kode, $nama, $luasM2, $kedalamanM),
            default => throw new InvalidPondDataException("Jenis kolam '{$jenisAir}' tidak dikenal."),
        };
    }

    /**
     * @return array<string, string> kode jenis air => label
     */
    public static function jenisOptions(): array
    {
        return [
            self::AIR_TAWAR => 'Air Tawar',
            self::AIR_PAYAU => 'Air Payau',
        ];
    }
}
