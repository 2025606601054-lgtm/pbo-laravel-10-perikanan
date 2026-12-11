<?php

namespace App\Models;

use App\Domain\Harvest\CycleSnapshot;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CultivationCycle extends Model
{
    public const STATUS_AKTIF = 'aktif';
    public const STATUS_PANEN = 'panen';

    protected $fillable = [
        'kode', 'pond_id', 'fish_seed_id', 'tanggal_tebar', 'jumlah_tebar', 'bobot_awal_g',
        'harga_jual_per_kg', 'status', 'tanggal_panen', 'hasil_panen_kg', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_tebar' => 'date',
            'tanggal_panen' => 'date',
            'jumlah_tebar' => 'integer',
            'bobot_awal_g' => 'float',
            'harga_jual_per_kg' => 'float',
            'hasil_panen_kg' => 'float',
        ];
    }

    public function pond(): BelongsTo
    {
        return $this->belongsTo(Pond::class);
    }

    public function fishSeed(): BelongsTo
    {
        return $this->belongsTo(FishSeed::class);
    }

    public function feedingSchedules(): HasMany
    {
        return $this->hasMany(FeedingSchedule::class);
    }

    public function distributions(): HasMany
    {
        return $this->hasMany(Distribution::class);
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn (Builder $q) => $q->where(function (Builder $w) use ($keyword) {
            $w->where('kode', 'like', "%{$keyword}%")
                ->orWhereHas('pond', fn (Builder $p) => $p->where('nama', 'like', "%{$keyword}%"))
                ->orWhereHas('fishSeed', fn (Builder $s) => $s->where('nama', 'like', "%{$keyword}%"));
        }));
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $q) => $q->where('status', $status));
    }

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    /**
     * Potret siklus untuk dihitung oleh HarvestEstimator (butuh relasi fishSeed).
     */
    public function snapshot(): CycleSnapshot
    {
        $seed = $this->fishSeed;

        return new CycleSnapshot(
            jumlahTebar: $this->jumlah_tebar,
            bobotAwalGram: $this->bobot_awal_g,
            targetBobotGram: $seed->target_bobot_panen_g,
            targetSurvivalRate: $seed->target_survival_rate,
            masaPemeliharaanHari: $seed->masa_pemeliharaan_hari,
            tanggalTebar: $this->tanggal_tebar,
            hargaJualPerKg: $this->harga_jual_per_kg,
        );
    }

    /**
     * Total pakan (kg) yang sudah selesai diberikan.
     */
    public function totalPakanSelesaiKg(): float
    {
        return (float) $this->feedingSchedules()->where('status', FeedingSchedule::STATUS_SELESAI)->sum('jumlah_kg');
    }

    /**
     * FCR aktual = total pakan / berat hasil panen (null bila belum panen).
     */
    public function fcrAktual(): ?float
    {
        if (! $this->hasil_panen_kg || $this->hasil_panen_kg <= 0) {
            return null;
        }

        return round($this->totalPakanSelesaiKg() / $this->hasil_panen_kg, 2);
    }
}
