<?php

namespace Database\Seeders;

use App\Models\FishSeed;
use App\Models\Pond;
use Illuminate\Database\Seeder;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $ponds = [
            ['K-01', 'Kolam Nila 1', 'air_tawar', 600, 1.5, 'Blok Barat', 'aktif'],
            ['K-02', 'Kolam Lele 1', 'air_tawar', 300, 1.2, 'Blok Barat', 'aktif'],
            ['K-03', 'Kolam Patin 1', 'air_tawar', 800, 2.0, 'Blok Tengah', 'aktif'],
            ['K-04', 'Kolam Cadangan', 'air_tawar', 400, 1.5, 'Blok Timur', 'perbaikan'],
            ['T-01', 'Tambak Vaname A', 'air_payau', 1000, 1.2, 'Pesisir Utara', 'aktif'],
            ['T-02', 'Tambak Bandeng B', 'air_payau', 2000, 1.0, 'Pesisir Utara', 'aktif'],
        ];

        foreach ($ponds as [$kode, $nama, $jenis, $luas, $dalam, $lokasi, $status]) {
            Pond::updateOrCreate(['kode' => $kode], [
                'nama' => $nama, 'jenis' => $jenis, 'luas_m2' => $luas,
                'kedalaman_m' => $dalam, 'lokasi' => $lokasi, 'status' => $status,
            ]);
        }

        $seeds = [
            ['Nila GIFT', 'Oreochromis niloticus', 'air_tawar', 'BBI Sukabumi', 350, 150, 500, 85, 1.3],
            ['Lele Sangkuriang', 'Clarias gariepinus', 'air_tawar', 'Hatchery Mina Jaya', 250, 90, 180, 80, 1.0],
            ['Patin Siam', 'Pangasius hypophthalmus', 'air_tawar', 'BBI Sukabumi', 300, 180, 800, 80, 1.4],
            ['Udang Vaname', 'Litopenaeus vannamei', 'air_payau', 'Hatchery Windu Sejahtera', 60, 110, 20, 80, 1.4],
            ['Bandeng', 'Chanos chanos', 'air_payau', 'Balai Benih Pantura', 150, 150, 300, 75, 1.8],
        ];

        foreach ($seeds as [$nama, $spesies, $jenis, $supplier, $harga, $masa, $bobot, $sr, $fcr]) {
            FishSeed::updateOrCreate(['nama' => $nama], [
                'spesies' => $spesies, 'jenis_air' => $jenis, 'supplier' => $supplier,
                'harga_per_ekor' => $harga, 'masa_pemeliharaan_hari' => $masa,
                'target_bobot_panen_g' => $bobot, 'target_survival_rate' => $sr, 'target_fcr' => $fcr,
            ]);
        }
    }
}
