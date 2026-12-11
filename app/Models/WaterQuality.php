<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WaterQuality extends Model
{
    protected $fillable = [
        'pond_id', 'user_id', 'tanggal_ukur', 'ph', 'suhu', 'oksigen_terlarut', 'amonia',
        'salinitas', 'status', 'catatan_evaluasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_ukur' => 'datetime',
            'ph' => 'float',
            'suhu' => 'float',
            'oksigen_terlarut' => 'float',
            'amonia' => 'float',
            'salinitas' => 'float',
        ];
    }

    public function pond(): BelongsTo
    {
        return $this->belongsTo(Pond::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $q) => $q->where('status', $status));
    }

    public function scopeUntukKolam(Builder $query, ?string $pondId): Builder
    {
        return $query->when($pondId, fn (Builder $q) => $q->where('pond_id', $pondId));
    }

    /**
     * Pengukuran terbaru untuk setiap kolam.
     */
    public function scopeTerbaruPerKolam(Builder $query): Builder
    {
        return $query->whereIn('id', function ($sub) {
            $sub->selectRaw('MAX(id)')->from('water_qualities')->groupBy('pond_id');
        });
    }
}
