@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@use('App\Support\Format')

@php
    $kartu = [
        ['Total Kolam', $statistik['kolam_total'], 'bi-grid-3x3-gap', 'Kolam terdaftar'],
        ['Siklus Aktif', $statistik['siklus_aktif'], 'bi-arrow-repeat', 'Kolam sedang dipakai'],
        ['Estimasi Biomassa', Format::kg($statistik['biomassa_kg'], 0), 'bi-activity', 'Seluruh siklus aktif'],
        ['Panen Bulan Ini', Format::kg($statistik['panen_bulan_ini_kg'], 0), 'bi-basket', 'Hasil panen tercatat'],
        ['Nilai Distribusi', Format::rupiah($statistik['distribusi_bulan_ini']), 'bi-truck', 'Pengiriman bulan ini'],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($kartu as [$judul, $nilai, $ikon, $ket])
        <div class="col-6 col-xl">
            <div class="card stat-card shadow-sm h-100"><div class="card-body">
                <div class="d-flex justify-content-between"><span class="text-muted small">{{ $judul }}</span><i class="bi {{ $ikon }} text-info"></i></div>
                <div class="fs-4 fw-bold">{{ $nilai }}</div>
                <div class="text-muted small">{{ $ket }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-event me-1"></i>Estimasi Panen Terdekat</div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Siklus</th><th>Kolam</th><th>Progres</th><th>Estimasi Panen</th><th class="text-end">Biomassa</th></tr></thead>
                    <tbody>
                    @forelse ($estimasi as $row)
                        <tr>
                            <td><a href="{{ route('siklus.show', $row['cycle']) }}">{{ $row['cycle']->kode }}</a><div class="small text-muted">{{ $row['cycle']->fishSeed->nama }}</div></td>
                            <td>{{ $row['cycle']->pond->nama }}</td>
                            <td style="min-width:120px"><div class="progress" style="height: 8px"><div class="progress-bar bg-info" style="width: {{ $row['estimate']->progresPersen }}%"></div></div><small>{{ $row['estimate']->progresPersen }}%</small></td>
                            <td>{{ Format::tanggal($row['estimate']->tanggalPanen) }}<div class="small text-muted">{{ $row['estimate']->sisaHari }} hari lagi</div></td>
                            <td class="text-end">{{ Format::kg($row['estimate']->biomassaPanenKg, 0) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada siklus budidaya aktif.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-exclamation-triangle me-1 text-warning"></i>Peringatan Kualitas Air</div>
            <ul class="list-group list-group-flush">
                @forelse ($peringatanAir as $q)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between"><strong>{{ $q->pond->nama }}</strong><x-status-badge :status="$q->status" /></div>
                        <div class="small text-muted">{{ $q->catatan_evaluasi }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Semua kolam dalam kondisi baik.</li>
                @endforelse
            </ul>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-calendar-check me-1 text-info"></i>Jadwal Pakan Hari Ini</div>
            <ul class="list-group list-group-flush">
                @forelse ($pakanHariIni as $f)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div><strong>{{ $f->jam }}</strong> · {{ $f->cultivationCycle->pond->nama }}<div class="small text-muted">{{ $f->jenis_pakan }} — {{ Format::kg($f->jumlah_kg) }}</div></div>
                        <x-status-badge :status="$f->status" />
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada jadwal pakan hari ini.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
