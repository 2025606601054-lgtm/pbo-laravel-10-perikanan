<?php

namespace App\Domain\Pond;

use App\Domain\Water\WaterEvaluation;
use App\Domain\Water\WaterReading;
use App\Exceptions\InvalidPondDataException;
use App\Interfaces\WaterQualityInterface;

/**
 * Abstract class induk seluruh jenis kolam budidaya (Materi 8 - Abstraction).
 *
 * - Tidak dapat diinstansiasi langsung; wajib di-extend (FreshwaterPond, BrackishPond).
 * - Property bersifat private dan hanya diakses lewat getter/setter (Materi 5 - Encapsulation).
 * - Memiliki constructor & destructor (Materi 4) serta anggota static (Materi 10).
 */
abstract class AquaculturePond implements WaterQualityInterface
{
    private static int $instanceCount = 0;

    private string $kode;

    private string $nama;

    private float $luasM2;

    private float $kedalamanM;

    public function __construct(string $kode, string $nama, float $luasM2, float $kedalamanM)
    {
        $this->setKode($kode);
        $this->setNama($nama);
        $this->setLuasM2($luasM2);
        $this->setKedalamanM($kedalamanM);

        self::$instanceCount++;
    }

    public function __destruct()
    {
        self::$instanceCount--;
    }

    /**
     * Jumlah objek kolam yang sedang hidup di memori (demonstrasi constructor/destructor + static).
     */
    public static function jumlahInstansiAktif(): int
    {
        return self::$instanceCount;
    }

    // ---------------------------------------------------------------
    // Getter & Setter (Encapsulation)
    // ---------------------------------------------------------------

    public function getKode(): string
    {
        return $this->kode;
    }

    public function setKode(string $kode): void
    {
        $kode = trim($kode);

        if ($kode === '') {
            throw new InvalidPondDataException('Kode kolam tidak boleh kosong.');
        }

        $this->kode = strtoupper($kode);
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $nama = trim($nama);

        if ($nama === '') {
            throw new InvalidPondDataException('Nama kolam tidak boleh kosong.');
        }

        $this->nama = $nama;
    }

    public function getLuasM2(): float
    {
        return $this->luasM2;
    }

    public function setLuasM2(float $luasM2): void
    {
        if ($luasM2 <= 0) {
            throw new InvalidPondDataException('Luas kolam harus lebih dari 0 m².');
        }

        $this->luasM2 = $luasM2;
    }

    public function getKedalamanM(): float
    {
        return $this->kedalamanM;
    }

    public function setKedalamanM(float $kedalamanM): void
    {
        if ($kedalamanM <= 0) {
            throw new InvalidPondDataException('Kedalaman kolam harus lebih dari 0 m.');
        }

        $this->kedalamanM = $kedalamanM;
    }

    // ---------------------------------------------------------------
    // Perilaku umum (diwarisi child class)
    // ---------------------------------------------------------------

    /**
     * Volume air kolam. `final`: perhitungan ini tidak boleh diubah child class.
     */
    final public function volumeM3(): float
    {
        return round($this->luasM2 * $this->kedalamanM, 2);
    }

    /**
     * Kapasitas tebar maksimal (ekor) = volume x kepadatan maksimal jenis kolam.
     */
    public function kapasitasMaksimalEkor(): int
    {
        return (int) floor($this->volumeM3() * $this->kepadatanMaksimalPerM3());
    }

    /**
     * Template method: mengevaluasi pengukuran memakai baku mutu milik child class
     * (implementasi dari WaterQualityInterface).
     */
    public function evaluate(WaterReading $reading): WaterEvaluation
    {
        $masalah = [];
        $status = WaterEvaluation::BAIK;

        foreach ($this->getStandards() as $parameter => $standar) {
            $nilai = $reading->valueOf($parameter);

            if ($nilai === null) {
                continue;
            }

            $kritis = ($standar['kritis_min'] !== null && $nilai < $standar['kritis_min'])
                || ($standar['kritis_max'] !== null && $nilai > $standar['kritis_max']);

            $diLuarNormal = ($standar['min'] !== null && $nilai < $standar['min'])
                || ($standar['max'] !== null && $nilai > $standar['max']);

            if ($kritis) {
                $status = WaterEvaluation::BURUK;
                $masalah[] = sprintf('%s %s (kritis)', $standar['label'], $this->formatNilai($nilai, $standar['satuan']));
            } elseif ($diLuarNormal) {
                $status = $status === WaterEvaluation::BURUK ? $status : WaterEvaluation::WASPADA;
                $masalah[] = sprintf('%s %s (di luar baku mutu)', $standar['label'], $this->formatNilai($nilai, $standar['satuan']));
            }
        }

        return new WaterEvaluation($status, $masalah);
    }

    private function formatNilai(float $nilai, string $satuan): string
    {
        $angka = rtrim(rtrim(number_format($nilai, 2, ',', ''), '0'), ',');

        return trim($angka.' '.$satuan);
    }

    // ---------------------------------------------------------------
    // Abstract methods: wajib diimplementasikan child class (Polymorphism)
    // ---------------------------------------------------------------

    /** Kode jenis air: 'air_tawar' atau 'air_payau'. */
    abstract public function jenisAir(): string;

    /** Kepadatan tebar maksimal (ekor per m³) sesuai karakter kolam. */
    abstract public function kepadatanMaksimalPerM3(): int;

    /** Deskripsi singkat karakter kolam. */
    abstract public function deskripsi(): string;
}
