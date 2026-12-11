<?php

namespace App\Models;

use App\Domain\Pond\AquaculturePond;
use App\Domain\Pond\PondFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pond extends Model
{
    public const STATUS_AKTIF = 'aktif';
    public const STATUS_PERBAIKAN = 'perbaikan';
    public const STATUS_NONAKTIF = 'nonaktif';

    protected $fillable = ['kode', 'nama', 'jenis', 'luas_m2', 'kedalaman_m', 'lokasi', 'status'];

    protected function casts(): array
    {
        return [
            'luas_m2' => 'float',
            'kedalaman_m' => 'float',
        ];
    }

    // ---- Relasi Eloquent (Materi 12) ----

    public function cultivationCycles(): HasMany
    {
        return $this->hasMany(CultivationCycle::class);
    }

    public function activeCycle(): HasOne
    {
        return $this->hasOne(CultivationCycle::class)->where('status', CultivationCycle::STATUS_AKTIF);
    }

    public function waterQualities(): HasMany
    {
        return $this->hasMany(WaterQuality::class);
    }

    // ---- Scope pencarian & filter ----

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn (Builder $q) => $q->where(function (Builder $w) use ($keyword) {
            $w->where('nama', 'like', "%{$keyword}%")
                ->orWhere('kode', 'like', "%{$keyword}%")
                ->orWhere('lokasi', 'like', "%{$keyword}%");
        }));
    }

    public function scopeJenis(Builder $query, ?string $jenis): Builder
    {
        return $query->when($jenis, fn (Builder $q) => $q->where('jenis', $jenis));
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $q) => $q->where('status', $status));
    }

    // ---- Jembatan ke objek domain (OOP murni) ----

    public function toDomain(): AquaculturePond
    {
        return PondFactory::make($this->jenis, $this->kode, $this->nama, $this->luas_m2, $this->kedalaman_m);
    }

    public function jenisLabel(): string
    {
        return PondFactory::jenisOptions()[$this->jenis] ?? $this->jenis;
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_AKTIF => 'Aktif',
            self::STATUS_PERBAIKAN => 'Perbaikan',
            self::STATUS_NONAKTIF => 'Nonaktif',
        ];
    }
}
