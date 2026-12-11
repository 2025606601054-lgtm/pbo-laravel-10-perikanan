<?php

namespace App\Services;

use App\Models\CultivationCycle;
use App\Models\Distribution;
use App\Models\Pond;
use App\Models\WaterQuality;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Menyusun data laporan periode: panen, distribusi, dan ringkasan kualitas air.
 */
final class ReportService
{
    /**
     * @return array{panen: Collection, distribusi: Collection, kualitasAir: Collection, totalPanenKg: float, totalDistribusiKg: float, totalNilai: float}
     */
    public function build(CarbonInterface $dari, CarbonInterface $sampai): array
    {
        $panen = CultivationCycle::with(['pond', 'fishSeed'])
            ->where('status', CultivationCycle::STATUS_PANEN)
            ->whereBetween('tanggal_panen', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal_panen')
            ->get();

        $distribusi = Distribution::with('cultivationCycle')
            ->whereBetween('tanggal_kirim', [$dari->toDateString(), $sampai->toDateString()])
            ->orderBy('tanggal_kirim')
            ->get();

        $kualitasAir = Pond::orderBy('kode')->get()->map(function (Pond $pond) use ($dari, $sampai) {
            $pengukuran = WaterQuality::where('pond_id', $pond->id)
                ->whereBetween('tanggal_ukur', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])
                ->get();

            return [
                'pond' => $pond,
                'total' => $pengukuran->count(),
                'baik' => $pengukuran->where('status', 'baik')->count(),
                'waspada' => $pengukuran->where('status', 'waspada')->count(),
                'buruk' => $pengukuran->where('status', 'buruk')->count(),
            ];
        })->filter(fn (array $row) => $row['total'] > 0)->values();

        return [
            'panen' => $panen,
            'distribusi' => $distribusi,
            'kualitasAir' => $kualitasAir,
            'totalPanenKg' => (float) $panen->sum('hasil_panen_kg'),
            'totalDistribusiKg' => (float) $distribusi->sum('jumlah_kg'),
            'totalNilai' => (float) $distribusi->sum(fn (Distribution $d) => $d->totalNilai()),
        ];
    }
}
