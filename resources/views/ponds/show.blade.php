@extends('layouts.app')
@section('title', 'Detail Kolam')
@section('content')
@use('App\Support\Format')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card shadow-sm mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><h5 class="mb-0">{{ $pond->nama }}</h5><x-status-badge :status="$pond->status" /></div>
            <div class="text-muted mb-3">{{ $pond->kode }} · {{ $pond->jenisLabel() }}@if ($pond->lokasi) · {{ $pond->lokasi }}@endif</div>
            <p class="small">{{ $domain->deskripsi() }}</p>
            <dl class="row mb-0 small">
                <dt class="col-6">Luas</dt><dd class="col-6">{{ Format::angka($domain->getLuasM2(), 0) }} m²</dd>
                <dt class="col-6">Kedalaman</dt><dd class="col-6">{{ Format::angka($domain->getKedalamanM(), 1) }} m</dd>
                <dt class="col-6">Volume air</dt><dd class="col-6">{{ Format::angka($domain->volumeM3(), 0) }} m³</dd>
                <dt class="col-6">Kepadatan maksimal</dt><dd class="col-6">{{ $domain->kepadatanMaksimalPerM3() }} ekor/m³</dd>
                <dt class="col-6">Kapasitas tebar</dt><dd class="col-6">{{ Format::angka($domain->kapasitasMaksimalEkor()) }} ekor</dd>
                <dt class="col-6">Siklus aktif</dt><dd class="col-6">{{ $pond->activeCycle ? $pond->activeCycle->kode.' ('.$pond->activeCycle->fishSeed->nama.')' : '—' }}</dd>
            </dl>
            <div class="small text-muted mt-2">Kelas domain: <code>{{ class_basename($domain) }}</code> (turunan <code>AquaculturePond</code>)</div>
        </div></div>
        <a href="{{ route('kolam.index') }}" class="btn btn-outline-secondary">← Kembali</a>
        <a href="{{ route('kolam.edit', $pond) }}" class="btn btn-primary">Ubah</a>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Baku Mutu Air ({{ $pond->jenisLabel() }})</div>
            <div class="table-responsive"><table class="table table-sm mb-0">
                <thead><tr><th>Parameter</th><th>Batas Normal</th><th>Batas Kritis</th></tr></thead>
                <tbody>
                @foreach ($standar as $s)
                    <tr>
                        <td>{{ $s['label'] }} {{ $s['satuan'] ? '('.$s['satuan'].')' : '' }}</td>
                        <td>{{ $s['min'] ?? '—' }} s/d {{ $s['max'] ?? '—' }}</td>
                        <td>{{ $s['kritis_min'] ?? '—' }} s/d {{ $s['kritis_max'] ?? '—' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        </div>
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Pengukuran Terakhir</div>
            <ul class="list-group list-group-flush">
                @forelse ($pengukuran as $q)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $q->tanggal_ukur->format('d/m/Y H:i') }} · pH {{ $q->ph }} · {{ $q->suhu }}°C · DO {{ $q->oksigen_terlarut }}</span>
                        <x-status-badge :status="$q->status" />
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada pengukuran.</li>
                @endforelse
            </ul>
        </div>
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Riwayat Siklus</div>
            <ul class="list-group list-group-flush">
                @forelse ($riwayat as $c)
                    <li class="list-group-item d-flex justify-content-between">
                        <a href="{{ route('siklus.show', $c) }}">{{ $c->kode }}</a>
                        <span>{{ $c->fishSeed->nama }} · {{ Format::tanggal($c->tanggal_tebar) }}</span>
                        <x-status-badge :status="$c->status" />
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada siklus.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
