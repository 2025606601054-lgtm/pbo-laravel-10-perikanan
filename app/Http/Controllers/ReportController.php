<?php

namespace App\Http\Controllers;

use App\Models\CultivationCycle;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(private readonly ReportService $reports)
    {
    }

    public function index(Request $request): View
    {
        [$dari, $sampai] = $this->periode($request);

        return view('reports.index', array_merge(
            $this->reports->build($dari, $sampai),
            ['dari' => $dari, 'sampai' => $sampai],
        ));
    }

    public function csv(Request $request): StreamedResponse
    {
        [$dari, $sampai] = $this->periode($request);
        $laporan = $this->reports->build($dari, $sampai);

        return response()->streamDownload(function () use ($laporan) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Siklus', 'Kolam', 'Benih', 'Tanggal Tebar', 'Tanggal Panen', 'Hasil Panen (kg)', 'FCR Aktual']);

            /** @var CultivationCycle $c */
            foreach ($laporan['panen'] as $c) {
                fputcsv($out, [
                    $c->kode,
                    $c->pond->nama,
                    $c->fishSeed->nama,
                    $c->tanggal_tebar->format('Y-m-d'),
                    $c->tanggal_panen?->format('Y-m-d'),
                    $c->hasil_panen_kg,
                    $c->fcrAktual() ?? '-',
                ]);
            }

            fclose($out);
        }, 'laporan-panen-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function periode(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $dari = $request->filled('dari') ? Carbon::parse($request->input('dari')) : now()->subDays(90);
        $sampai = $request->filled('sampai') ? Carbon::parse($request->input('sampai')) : now();

        return [$dari->startOfDay(), $sampai->endOfDay()];
    }
}
