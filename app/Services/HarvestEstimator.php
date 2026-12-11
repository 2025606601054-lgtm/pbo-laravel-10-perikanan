<?php

namespace App\Services;

use App\Domain\Harvest\CycleSnapshot;
use App\Domain\Harvest\HarvestEstimate;
use App\Interfaces\HarvestEstimatableInterface;
use DateTimeImmutable;
use DateTimeInterface;

/**
 * Estimasi panen dengan model pertumbuhan linear sederhana:
 * bobot dan jumlah hidup bergerak linear dari kondisi awal menuju target saat masa pemeliharaan selesai.
 */
final class HarvestEstimator implements HarvestEstimatableInterface
{
    public function estimate(CycleSnapshot $cycle, ?DateTimeInterface $today = null): HarvestEstimate
    {
        $today = DateTimeImmutable::createFromInterface($today ?? new DateTimeImmutable('now'));
        $tebar = DateTimeImmutable::createFromInterface($cycle->tanggalTebar)->setTime(0, 0);
        $hariIni = $today->setTime(0, 0);

        $masa = max(1, $cycle->masaPemeliharaanHari);
        $umur = max(0, (int) $tebar->diff($hariIni)->format('%r%a'));
        $progres = min(1.0, $umur / $masa);

        $bobotSaatIni = $cycle->bobotAwalGram + ($cycle->targetBobotGram - $cycle->bobotAwalGram) * $progres;

        $survivalAkhir = max(0.0, min(100.0, $cycle->targetSurvivalRate)) / 100;
        $jumlahHidup = (int) round($cycle->jumlahTebar * (1 - (1 - $survivalAkhir) * $progres));

        $biomassaSaatIni = $jumlahHidup * $bobotSaatIni / 1000;
        $biomassaPanen = $cycle->jumlahTebar * $survivalAkhir * $cycle->targetBobotGram / 1000;

        return new HarvestEstimate(
            umurHari: $umur,
            progresPersen: round($progres * 100, 1),
            bobotSaatIniGram: round($bobotSaatIni, 2),
            jumlahHidup: $jumlahHidup,
            biomassaSaatIniKg: round($biomassaSaatIni, 2),
            tanggalPanen: $tebar->modify("+{$masa} days"),
            sisaHari: max(0, $masa - $umur),
            biomassaPanenKg: round($biomassaPanen, 2),
            pendapatan: round($biomassaPanen * $cycle->hargaJualPerKg, 0),
        );
    }
}
