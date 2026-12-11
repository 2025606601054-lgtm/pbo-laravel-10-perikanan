@extends('layouts.app')
@section('title', 'Laporan Budidaya')
@section('content')
@use('App\Support\Format')
<form method="GET" class="d-flex flex-wrap gap-2 align-items-end mb-3 no-print">
    <div><label class="form-label small mb-0">Dari</label><input type="date" name="dari" value="{{ $dari->format('Y-m-d') }}" class="form-control"></div>
    <div><label class="form-label small mb-0">Sampai</label><input type="date" name="sampai" value="{{ $sampai->format('Y-m-d') }}" class="form-control"></div>
    <button class="btn btn-primary"><i class="bi bi-funnel"></i> Tampilkan</button>
    <a class="btn btn-outline-success" href="{{ route('laporan.csv', ['dari' => $dari->format('Y-m-d'), 'sampai' => $sampai->format('Y-m-d')]) }}"><i class="bi bi-filetype-csv"></i> Unduh CSV</a>
    <button type="button" class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
</form>
@error('sampai')<div class="alert alert-danger">{{ $message }}</div>@enderror

<h5 class="mb-1">Laporan Budidaya Perikanan</h5>
<p class="text-muted">Periode {{ Format::tanggal($dari) }} s/d {{ Format::tanggal($sampai) }}</p>

<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card stat-card shadow-sm"><div class="card-body"><div class="small text-muted">Total Panen</div><div class="fs-4 fw-bold">{{ Format::kg($totalPanenKg) }}</div></div></div></div>
    <div class="col-md-4"><div class="card stat-card shadow-sm"><div class="card-body"><div class="small text-muted">Total Distribusi</div><div class="fs-4 fw-bold">{{ Format::kg($totalDistribusiKg) }}</div></div></div></div>
    <div class="col-md-4"><div class="card stat-card shadow-sm"><div class="card-body"><div class="small text-muted">Nilai Distribusi</div><div class="fs-4 fw-bold">{{ Format::rupiah($totalNilai) }}</div></div></div></div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Hasil Panen</div>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead><tr><th>Siklus</th><th>Kolam</th><th>Benih</th><th>Tanggal Panen</th><th class="text-end">Hasil</th><th class="text-end">FCR Aktual</th></tr></thead>
        <tbody>
        @forelse ($panen as $c)
            <tr><td>{{ $c->kode }}</td><td>{{ $c->pond->nama }}</td><td>{{ $c->fishSeed->nama }}</td><td>{{ Format::tanggal($c->tanggal_panen) }}</td><td class="text-end">{{ Format::kg($c->hasil_panen_kg) }}</td><td class="text-end">{{ $c->fcrAktual() ?? '—' }}</td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada panen pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-semibold">Distribusi</div>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead><tr><th>Tanggal</th><th>Tujuan</th><th>Siklus</th><th class="text-end">Jumlah</th><th class="text-end">Nilai</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($distribusi as $d)
            <tr><td>{{ Format::tanggal($d->tanggal_kirim) }}</td><td>{{ $d->tujuan }}</td><td>{{ $d->cultivationCycle->kode }}</td><td class="text-end">{{ Format::kg($d->jumlah_kg) }}</td><td class="text-end">{{ $d->totalNilaiRupiah() }}</td><td><x-status-badge :status="$d->status" /></td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada distribusi pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Ringkasan Kualitas Air per Kolam</div>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0">
        <thead><tr><th>Kolam</th><th class="text-end">Pengukuran</th><th class="text-end">Baik</th><th class="text-end">Waspada</th><th class="text-end">Buruk</th></tr></thead>
        <tbody>
        @forelse ($kualitasAir as $row)
            <tr><td>{{ $row['pond']->kode }} — {{ $row['pond']->nama }}</td><td class="text-end">{{ $row['total'] }}</td><td class="text-end">{{ $row['baik'] }}</td><td class="text-end">{{ $row['waspada'] }}</td><td class="text-end">{{ $row['buruk'] }}</td></tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada pengukuran pada periode ini.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</div>
@endsection
