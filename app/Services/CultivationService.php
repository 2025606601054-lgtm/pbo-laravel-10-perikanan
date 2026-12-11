<?php

namespace App\Services;

use App\Exceptions\JenisAirTidakSesuaiException;
use App\Exceptions\KapasitasKolamTerlampauiException;
use App\Exceptions\KolamSedangDipakaiException;
use App\Exceptions\SiklusTidakAktifException;
use App\Models\CultivationCycle;
use App\Models\FishSeed;
use App\Models\Pond;

/**
 * Aturan bisnis siklus budidaya: penebaran benih dan pencatatan panen.
 */
final class CultivationService
{
    public function tebar(array $data): CultivationCycle
    {
        $this->validasiPenebaran($data);

        return CultivationCycle::create(array_merge($data, [
            'kode' => $this->generateKode($data['tanggal_tebar']),
            'status' => CultivationCycle::STATUS_AKTIF,
        ]));
    }

    public function perbarui(CultivationCycle $cycle, array $data): CultivationCycle
    {
        if (! $cycle->isAktif()) {
            throw new SiklusTidakAktifException('Siklus yang sudah dipanen tidak dapat diubah.');
        }

        $this->validasiPenebaran($data, $cycle);
        $cycle->update($data);

        return $cycle;
    }

    /**
     * @param  array{tanggal_panen: string, hasil_panen_kg: float|string, harga_jual_per_kg: float|string}  $data
     */
    public function panen(CultivationCycle $cycle, array $data): CultivationCycle
    {
        if (! $cycle->isAktif()) {
            throw new SiklusTidakAktifException('Siklus ini sudah dipanen atau ditutup.');
        }

        $cycle->update([
            'tanggal_panen' => $data['tanggal_panen'],
            'hasil_panen_kg' => $data['hasil_panen_kg'],
            'harga_jual_per_kg' => $data['harga_jual_per_kg'],
            'status' => CultivationCycle::STATUS_PANEN,
        ]);

        return $cycle;
    }

    private function validasiPenebaran(array $data, ?CultivationCycle $sedangDiubah = null): void
    {
        $pond = Pond::findOrFail($data['pond_id']);
        $seed = FishSeed::findOrFail($data['fish_seed_id']);

        if ($pond->jenis !== $seed->jenis_air) {
            throw new JenisAirTidakSesuaiException(
                "Benih {$seed->nama} untuk {$seed->jenisLabel()} tidak cocok ditebar di {$pond->nama} ({$pond->jenisLabel()})."
            );
        }

        $kolamTerpakai = CultivationCycle::query()
            ->where('pond_id', $pond->id)
            ->where('status', CultivationCycle::STATUS_AKTIF)
            ->when($sedangDiubah, fn ($q) => $q->where('id', '!=', $sedangDiubah->id))
            ->exists();

        if ($kolamTerpakai) {
            throw new KolamSedangDipakaiException("{$pond->nama} masih memiliki siklus budidaya aktif.");
        }

        $kapasitas = $pond->toDomain()->kapasitasMaksimalEkor();

        if ((int) $data['jumlah_tebar'] > $kapasitas) {
            throw new KapasitasKolamTerlampauiException(
                'Jumlah tebar '.number_format((int) $data['jumlah_tebar'], 0, ',', '.').
                ' ekor melebihi kapasitas '.$pond->nama.' ('.number_format($kapasitas, 0, ',', '.').' ekor).'
            );
        }
    }

    private function generateKode(string $tanggalTebar): string
    {
        $prefix = 'SK-'.date('Ym', strtotime($tanggalTebar));
        $urutan = CultivationCycle::where('kode', 'like', $prefix.'-%')->count() + 1;

        // Lewati nomor yang sudah terpakai (mis. setelah ada siklus yang dihapus).
        while (CultivationCycle::where('kode', sprintf('%s-%03d', $prefix, $urutan))->exists()) {
            $urutan++;
        }

        return sprintf('%s-%03d', $prefix, $urutan);
    }
}
