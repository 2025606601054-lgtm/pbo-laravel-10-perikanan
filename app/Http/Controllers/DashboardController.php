<?php

namespace App\Http\Controllers;

use App\Models\CultivationCycle;
use App\Models\Distribution;
use App\Models\FeedingSchedule;
use App\Models\Pond;
use App\Models\WaterQuality;
use App\Services\HarvestEstimator;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly HarvestEstimator $estimator)
    {
    }

    public function index(): View
    {
        $siklusAktif = CultivationCycle::with(['pond', 'fishSeed'])->aktif()->get();

        $estimasi = $siklusAktif->map(fn (CultivationCycle $c) => [
            'cycle' => $c,
            'estimate' => $this->estimator->estimate($c->snapshot()),
        ])->sortBy(fn (array $row) => $row['estimate']->sisaHari)->values();

        $statistik = [
            'kolam_total' => Pond::count(),
            'kolam_dipakai' => $siklusAktif->count(),
            'siklus_aktif' => $siklusAktif->count(),
            'biomassa_kg' => round($estimasi->sum(fn ($r) => $r['estimate']->biomassaSaatIniKg), 2),
            'panen_bulan_ini_kg' => (float) CultivationCycle::where('status', CultivationCycle::STATUS_PANEN)
                ->whereBetween('tanggal_panen', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                ->sum('hasil_panen_kg'),
            'distribusi_bulan_ini' => Distribution::whereBetween('tanggal_kirim', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
                ->get()
                ->sum(fn (Distribution $d) => $d->totalNilai()),
        ];

        return view('dashboard', [
            'statistik' => $statistik,
            'estimasi' => $estimasi->take(5),
            'peringatanAir' => WaterQuality::with('pond')->terbaruPerKolam()
                ->whereIn('status', ['waspada', 'buruk'])->orderByDesc('tanggal_ukur')->get(),
            'pakanHariIni' => FeedingSchedule::with('cultivationCycle.pond')
                ->whereDate('tanggal', today())->orderBy('jam')->get(),
        ]);
    }
}
