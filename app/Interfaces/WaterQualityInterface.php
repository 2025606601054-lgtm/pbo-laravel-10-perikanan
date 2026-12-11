<?php

namespace App\Interfaces;

use App\Domain\Water\WaterEvaluation;
use App\Domain\Water\WaterReading;

/**
 * Kontrak penilaian kualitas air (Materi 9 - Interface).
 *
 * Setiap jenis kolam wajib menyediakan baku mutu air sendiri
 * dan mampu mengevaluasi hasil pengukuran terhadap baku mutu tersebut.
 */
interface WaterQualityInterface
{
    /**
     * Baku mutu air per parameter.
     *
     * @return array<string, array{label: string, satuan: string, min: ?float, max: ?float, kritis_min: ?float, kritis_max: ?float}>
     */
    public function getStandards(): array;

    /**
     * Menilai satu hasil pengukuran terhadap baku mutu kolam.
     */
    public function evaluate(WaterReading $reading): WaterEvaluation;
}
