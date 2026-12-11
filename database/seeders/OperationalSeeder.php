<?php

namespace Database\Seeders;

use App\Models\CultivationCycle;
use App\Models\Distribution;
use App\Models\FeedingSchedule;
use App\Models\FishSeed;
use App\Models\Pond;
use App\Models\User;
use App\Services\FeedCalculator;
use App\Services\HarvestEstimator;
use App\Services\WaterQualityService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class OperationalSeeder extends Seeder
{
    /** @var array<string, int> penghitung nomor urut kode siklus per bulan */
    private array $counter = [];

    public function run(): void
    {
        $operator = User::where('email', 'operator@tambak.test')->first();

        // [kode kolam, nama benih, umur tebar (hari), jumlah, bobot awal g, harga/kg, status, hasil panen kg, hari sejak panen]
        $siklus = [
            ['K-01', 'Nila GIFT', 70, 20000, 10, 32000, 'aktif', null, null],
            ['K-02', 'Lele Sangkuriang', 45, 10000, 5, 24000, 'aktif', null, null],
            ['T-01', 'Udang Vaname', 60, 80000, 0.05, 65000, 'aktif', null, null],
            ['K-03', 'Patin Siam', 200, 15000, 30, 21000, 'panen', 9800, 20],
            ['T-02', 'Bandeng', 170, 30000, 5, 28000, 'panen', 6500, 10],
        ];

        $cycles = [];
        foreach ($siklus as [$kodeKolam, $namaBenih, $umur, $jumlah, $bobot, $harga, $status, $hasil, $hariPanen]) {
            $tebar = Carbon::today()->subDays($umur);
            $cycles[$kodeKolam] = CultivationCycle::create([
                'kode' => $this->nextKode($tebar),
                'pond_id' => Pond::where('kode', $kodeKolam)->value('id'),
                'fish_seed_id' => FishSeed::where('nama', $namaBenih)->value('id'),
                'tanggal_tebar' => $tebar,
                'jumlah_tebar' => $jumlah,
                'bobot_awal_g' => $bobot,
                'harga_jual_per_kg' => $harga,
                'status' => $status,
                'tanggal_panen' => $hariPanen ? Carbon::today()->subDays($hariPanen) : null,
                'hasil_panen_kg' => $hasil,
                'catatan' => $status === 'aktif' ? 'Data contoh siklus berjalan.' : 'Data contoh siklus selesai.',
            ]);
        }

        $this->seedWaterQuality($operator);
        $this->seedFeedings($cycles);
        $this->seedDistributions($cycles);
    }

    private function nextKode(Carbon $tanggal): string
    {
        $prefix = 'SK-'.$tanggal->format('Ym');
        $this->counter[$prefix] = ($this->counter[$prefix] ?? 0) + 1;

        return sprintf('%s-%03d', $prefix, $this->counter[$prefix]);
    }

    private function seedWaterQuality(?User $operator): void
    {
        $service = app(WaterQualityService::class);

        foreach (Pond::where('status', '!=', 'perbaikan')->get() as $pond) {
            $payau = $pond->jenis === 'air_payau';

            for ($hari = 6; $hari >= 0; $hari--) {
                $variasi = ($hari % 3) * 0.1;
                $data = [
                    'pond_id' => $pond->id,
                    'user_id' => $operator?->id,
                    'tanggal_ukur' => Carbon::now()->subDays($hari)->setTime(7, 30),
                    'ph' => ($payau ? 8.0 : 7.2) + $variasi,
                    'suhu' => 29 + $variasi * 5,
                    'oksigen_terlarut' => 5.5 - $variasi,
                    'amonia' => 0.03 + $variasi / 10,
                    'salinitas' => $payau ? 20 + $hari : null,
                ];

                // Contoh kondisi bermasalah pada pengukuran terbaru agar dashboard menampilkan peringatan.
                if ($hari === 0 && $pond->kode === 'K-02') {
                    $data['ph'] = 6.3;
                }
                if ($hari === 0 && $pond->kode === 'T-01') {
                    $data['oksigen_terlarut'] = 2.0;
                    $data['suhu'] = 33;
                }

                $service->simpan($data);
            }
        }
    }

    /**
     * @param  array<string, CultivationCycle>  $cycles
     */
    private function seedFeedings(array $cycles): void
    {
        $estimator = new HarvestEstimator();
        $calculator = new FeedCalculator();

        foreach ($cycles as $cycle) {
            if (! $cycle->isAktif()) {
                continue;
            }

            $cycle->load('fishSeed');

            foreach ([2, 1, 0] as $hari) {
                $tanggal = Carbon::today()->subDays($hari);
                $estimate = $estimator->estimate($cycle->snapshot(), $tanggal);
                $total = $calculator->pakanHarianKg($estimate->biomassaSaatIniKg, $estimate->bobotSaatIniGram);
                $perSesi = $calculator->bagiPerSesi($total, 3);

                foreach (['07:00', '12:00', '17:00'] as $i => $jam) {
                    $selesai = $hari > 0 || $jam === '07:00';

                    FeedingSchedule::create([
                        'cultivation_cycle_id' => $cycle->id,
                        'tanggal' => $tanggal,
                        'jam' => $jam,
                        'jenis_pakan' => $calculator->jenisPakan($estimate->bobotSaatIniGram),
                        'jumlah_kg' => $perSesi[$i],
                        'status' => $selesai ? FeedingSchedule::STATUS_SELESAI : FeedingSchedule::STATUS_MENUNGGU,
                    ]);
                }
            }
        }
    }

    /**
     * @param  array<string, CultivationCycle>  $cycles
     */
    private function seedDistributions(array $cycles): void
    {
        $rows = [
            ['K-03', 'PT Segar Laut Nusantara', 'Jakarta', 15, 6000, 22000, Distribution::STATUS_SELESAI],
            ['K-03', 'Pasar Induk Kramat Jati', 'Jakarta', 12, 3000, 21500, Distribution::STATUS_SELESAI],
            ['T-02', 'CV Bandeng Presto Juwana', 'Pati', 8, 4000, 29000, Distribution::STATUS_SELESAI],
            ['T-02', 'Pengepul Sidoarjo', 'Sidoarjo', 3, 1500, 28500, Distribution::STATUS_DIKIRIM],
        ];

        foreach ($rows as [$kolam, $tujuan, $kota, $hariLalu, $jumlah, $harga, $status]) {
            Distribution::create([
                'cultivation_cycle_id' => $cycles[$kolam]->id,
                'tujuan' => $tujuan,
                'kota' => $kota,
                'tanggal_kirim' => Carbon::today()->subDays($hariLalu),
                'jumlah_kg' => $jumlah,
                'harga_per_kg' => $harga,
                'status' => $status,
            ]);
        }
    }
}
