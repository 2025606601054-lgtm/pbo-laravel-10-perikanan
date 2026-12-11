<?php

namespace App\Services;

use App\Domain\Pond\PondFactory;
use App\Domain\Water\WaterEvaluation;
use App\Domain\Water\WaterReading;
use App\Models\Pond;
use App\Models\WaterQuality;

/**
 * Menyimpan hasil pengukuran kualitas air beserta evaluasinya
 * memakai objek domain kolam (polymorphism: tiap kolam punya baku mutu sendiri).
 */
final class WaterQualityService
{
    public function evaluate(Pond $pond, array $data): WaterEvaluation
    {
        $reading = new WaterReading(
            ph: (float) $data['ph'],
            suhu: (float) $data['suhu'],
            oksigenTerlarut: (float) $data['oksigen_terlarut'],
            amonia: (float) $data['amonia'],
            salinitas: isset($data['salinitas']) && $data['salinitas'] !== '' ? (float) $data['salinitas'] : null,
        );

        return $pond->toDomain()->evaluate($reading);
    }

    public function simpan(array $data, ?WaterQuality $existing = null): WaterQuality
    {
        $pond = Pond::findOrFail($data['pond_id']);
        $evaluasi = $this->evaluate($pond, $data);

        $payload = array_merge($data, [
            'status' => $evaluasi->status(),
            'catatan_evaluasi' => $evaluasi->ringkasan(),
        ]);

        if ($existing) {
            $existing->update($payload);

            return $existing;
        }

        return WaterQuality::create($payload);
    }

    /**
     * @return array<string, string>
     */
    public static function statusLabels(): array
    {
        return [
            WaterEvaluation::BAIK => 'Baik',
            WaterEvaluation::WASPADA => 'Waspada',
            WaterEvaluation::BURUK => 'Buruk',
        ];
    }
}
