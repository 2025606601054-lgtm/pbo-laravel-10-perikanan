<?php

namespace App\Domain\Pond;

/**
 * Child class kolam air tawar (nila, lele, patin, gurami, dll) - Materi 6 Inheritance.
 */
final class FreshwaterPond extends AquaculturePond
{
    public function jenisAir(): string
    {
        return 'air_tawar';
    }

    public function kepadatanMaksimalPerM3(): int
    {
        return 50;
    }

    public function deskripsi(): string
    {
        return 'Kolam air tawar (salinitas hampir 0 ppt) untuk ikan konsumsi air tawar.';
    }

    public function getStandards(): array
    {
        return [
            'ph' => ['label' => 'pH', 'satuan' => '', 'min' => 6.5, 'max' => 8.5, 'kritis_min' => 6.0, 'kritis_max' => 9.0],
            'suhu' => ['label' => 'Suhu', 'satuan' => '°C', 'min' => 25.0, 'max' => 32.0, 'kritis_min' => 20.0, 'kritis_max' => 35.0],
            'do' => ['label' => 'Oksigen terlarut', 'satuan' => 'mg/L', 'min' => 4.0, 'max' => null, 'kritis_min' => 2.0, 'kritis_max' => null],
            'amonia' => ['label' => 'Amonia', 'satuan' => 'mg/L', 'min' => null, 'max' => 0.1, 'kritis_min' => null, 'kritis_max' => 0.5],
            'salinitas' => ['label' => 'Salinitas', 'satuan' => 'ppt', 'min' => null, 'max' => 5.0, 'kritis_min' => null, 'kritis_max' => 10.0],
        ];
    }
}
