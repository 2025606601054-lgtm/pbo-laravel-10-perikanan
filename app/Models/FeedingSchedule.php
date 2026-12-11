<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FeedingSchedule extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_SELESAI = 'selesai';

    protected $fillable = ['cultivation_cycle_id', 'tanggal', 'jam', 'jenis_pakan', 'jumlah_kg', 'status', 'catatan'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah_kg' => 'float',
        ];
    }

    public function cultivationCycle(): BelongsTo
    {
        return $this->belongsTo(CultivationCycle::class);
    }

    public function scopeTanggal(Builder $query, ?string $tanggal): Builder
    {
        return $query->when($tanggal, fn (Builder $q) => $q->whereDate('tanggal', $tanggal));
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $q) => $q->where('status', $status));
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn (Builder $q) => $q->where(function (Builder $w) use ($keyword) {
            $w->where('jenis_pakan', 'like', "%{$keyword}%")
                ->orWhereHas('cultivationCycle', fn (Builder $c) => $c->where('kode', 'like', "%{$keyword}%"));
        }));
    }
}
