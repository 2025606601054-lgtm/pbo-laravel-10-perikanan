<?php

namespace App\Services;

use App\Exceptions\SiklusTidakAktifException;
use App\Exceptions\StokPanenTidakCukupException;
use App\Models\CultivationCycle;
use App\Models\Distribution;

/**
 * Aturan bisnis distribusi: total distribusi tidak boleh melebihi hasil panen.
 */
final class DistributionService
{
    public function stokTersedia(CultivationCycle $cycle, ?Distribution $kecuali = null): float
    {
        $terdistribusi = $cycle->distributions()
            ->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali->id))
            ->sum('jumlah_kg');

        return round((float) $cycle->hasil_panen_kg - (float) $terdistribusi, 2);
    }

    public function catat(array $data, ?Distribution $existing = null): Distribution
    {
        $cycle = CultivationCycle::findOrFail($data['cultivation_cycle_id']);

        if ($cycle->status !== CultivationCycle::STATUS_PANEN) {
            throw new SiklusTidakAktifException('Distribusi hanya dapat dicatat untuk siklus yang sudah dipanen.');
        }

        $stok = $this->stokTersedia($cycle, $existing);

        if ((float) $data['jumlah_kg'] > $stok) {
            throw new StokPanenTidakCukupException(
                'Jumlah distribusi '.number_format((float) $data['jumlah_kg'], 2, ',', '.').
                ' kg melebihi stok tersedia '.number_format($stok, 2, ',', '.').' kg.'
            );
        }

        if ($existing) {
            $existing->update($data);

            return $existing;
        }

        return Distribution::create($data);
    }
}
