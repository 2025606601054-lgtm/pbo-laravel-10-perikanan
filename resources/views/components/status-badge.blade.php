@props(['status'])
@php
    $warna = match ($status) {
        'baik', 'aktif', 'selesai' => 'success',
        'waspada', 'perbaikan', 'dikirim', 'menunggu' => 'warning',
        'buruk', 'nonaktif' => 'danger',
        'panen', 'dijadwalkan' => 'primary',
        default => 'secondary',
    };
@endphp
<span class="badge text-bg-{{ $warna }}">{{ ucfirst($status) }}</span>
