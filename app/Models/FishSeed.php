<?php

namespace App\Models;

use App\Domain\Pond\PondFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FishSeed extends Model
{
    protected $fillable = [
        'nama', 'spesies', 'jenis_air', 'supplier', 'harga_per_ekor',
        'masa_pemeliharaan_hari', 'target_bobot_panen_g', 'target_survival_rate', 'target_fcr',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_ekor' => 'float',
            'masa_pemeliharaan_hari' => 'integer',
            'target_bobot_panen_g' => 'float',
            'target_survival_rate' => 'float',
            'target_fcr' => 'float',
        ];
    }

    public function cultivationCycles(): HasMany
    {
        return $this->hasMany(CultivationCycle::class);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn (Builder $q) => $q->where(function (Builder $w) use ($keyword) {
            $w->where('nama', 'like', "%{$keyword}%")
                ->orWhere('spesies', 'like', "%{$keyword}%")
                ->orWhere('supplier', 'like', "%{$keyword}%");
        }));
    }

    public function scopeJenisAir(Builder $query, ?string $jenis): Builder
    {
        return $query->when($jenis, fn (Builder $q) => $q->where('jenis_air', $jenis));
    }

    public function jenisLabel(): string
    {
        return PondFactory::jenisOptions()[$this->jenis_air] ?? $this->jenis_air;
    }
}
