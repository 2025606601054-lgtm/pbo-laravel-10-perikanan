<?php

namespace App\Traits;

use DateTimeInterface;

/**
 * Trait pemformatan angka & tanggal gaya Indonesia (Materi 10 - Trait).
 * Dipakai ulang oleh App\Support\Format dan model Distribution.
 */
trait FormatsIndonesian
{
    public static function rupiah(float|int|string|null $nilai): string
    {
        return 'Rp '.number_format((float) $nilai, 0, ',', '.');
    }

    public static function kg(float|int|string|null $nilai, int $desimal = 2): string
    {
        return number_format((float) $nilai, $desimal, ',', '.').' kg';
    }

    public static function angka(float|int|string|null $nilai, int $desimal = 0): string
    {
        return number_format((float) $nilai, $desimal, ',', '.');
    }

    public static function tanggal(?DateTimeInterface $tanggal, string $format = 'd/m/Y'): string
    {
        return $tanggal ? $tanggal->format($format) : '-';
    }
}
