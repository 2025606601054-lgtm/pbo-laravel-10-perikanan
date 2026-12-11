<?php

namespace App\Models;

use App\Traits\FormatsIndonesian;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Distribution extends Model
{
    use FormatsIndonesian;

    public const STATUS_DIJADWALKAN = 'dijadwalkan';
    public const STATUS_DIKIRIM = 'dikirim';
    public const STATUS_SELESAI = 'selesai';

    protected $fillable = [
        'cultivation_cycle_id', 'tujuan', 'kota', 'tanggal_kirim', 'jumlah_kg', 'harga_per_kg', 'status', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kirim' => 'date',
            'jumlah_kg' => 'float',
            'harga_per_kg' => 'float',
        ];
    }

    public function cultivationCycle(): BelongsTo
    {
        return $this->belongsTo(CultivationCycle::class);
    }

    public function totalNilai(): float
    {
        return round($this->jumlah_kg * $this->harga_per_kg, 0);
    }

    public function totalNilaiRupiah(): string
    {
        return self::rupiah($this->totalNilai());
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn (Builder $q) => $q->where(function (Builder $w) use ($keyword) {
            $w->where('tujuan', 'like', "%{$keyword}%")
                ->orWhere('kota', 'like', "%{$keyword}%")
                ->orWhereHas('cultivationCycle', fn (Builder $c) => $c->where('kode', 'like', "%{$keyword}%"));
        }));
    }

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $q) => $q->where('status', $status));
    }

    /**
     * @return array<string, string>
     */
    public static function statusOptions(): array
    {
        return [
            self::STATUS_DIJADWALKAN => 'Dijadwalkan',
            self::STATUS_DIKIRIM => 'Dikirim',
            self::STATUS_SELESAI => 'Selesai',
        ];
    }
}
