<?php

namespace App\Domain\Pond;

/**
 * Child class tambak air payau (udang vaname, bandeng, kakap, dll) - Materi 6 Inheritance.
 * Method yang sama (kepadatan, baku mutu) menghasilkan perilaku berbeda - Materi 7 Polymorphism.
 */
final class BrackishPond extends AquaculturePond
{
    public function jenisAir(): string
    {
        return 'air_payau';
    }

    public function kepadatanMaksimalPerM3(): int
    {
        return 80;
    }

    public function deskripsi(): string
    {
        return 'Tambak air payau (salinitas 10-30 ppt) untuk udang, bandeng, dan ikan payau lainnya.';
    }

    public function getStandards(): array
    {
        return [
            'ph' => ['label' => 'pH', 'satuan' => '', 'min' => 7.5, 'max' => 8.5, 'kritis_min' => 7.0, 'kritis_max' => 9.0],
            'suhu' => ['label' => 'Suhu', 'satuan' => '°C', 'min' => 28.0, 'max' => 32.0, 'kritis_min' => 24.0, 'kritis_max' => 35.0],
            'do' => ['label' => 'Oksigen terlarut', 'satuan' => 'mg/L', 'min' => 4.0, 'max' => null, 'kritis_min' => 2.5, 'kritis_max' => null],
            'amonia' => ['label' => 'Amonia', 'satuan' => 'mg/L', 'min' => null, 'max' => 0.1, 'kritis_min' => null, 'kritis_max' => 0.3],
            'salinitas' => ['label' => 'Salinitas', 'satuan' => 'ppt', 'min' => 10.0, 'max' => 30.0, 'kritis_min' => 5.0, 'kritis_max' => 35.0],
        ];
    }
}
