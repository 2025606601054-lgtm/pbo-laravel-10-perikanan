@extends('layouts.app')
@section('title', 'Siklus '.$cycle->kode)
@section('content')
@use('App\Support\Format')
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card shadow-sm mb-3"><div class="card-body">
            <div class="d-flex justify-content-between"><h5 class="mb-0">{{ $cycle->kode }}</h5><x-status-badge :status="$cycle->status" /></div>
            <div class="text-muted mb-3">{{ $cycle->pond->nama }} · {{ $cycle->fishSeed->nama }}</div>
            <dl class="row mb-0 small">
                <dt class="col-6">Tanggal tebar</dt><dd class="col-6">{{ Format::tanggal($cycle->tanggal_tebar) }}</dd>
                <dt class="col-6">Jumlah tebar</dt><dd class="col-6">{{ Format::angka($cycle->jumlah_tebar) }} ekor</dd>
                <dt class="col-6">Bobot awal</dt><dd class="col-6">{{ $cycle->bobot_awal_g }} g</dd>
                <dt class="col-6">Target harga</dt><dd class="col-6">{{ Format::rupiah($cycle->harga_jual_per_kg) }}/kg</dd>
                @unless ($cycle->isAktif())
                    <dt class="col-6">Tanggal panen</dt><dd class="col-6">{{ Format::tanggal($cycle->tanggal_panen) }}</dd>
                    <dt class="col-6">Hasil panen</dt><dd class="col-6">{{ Format::kg($cycle->hasil_panen_kg) }}</dd>
                    <dt class="col-6">FCR aktual</dt><dd class="col-6">{{ $cycle->fcrAktual() ?? '—' }}</dd>
                    <dt class="col-6">Stok belum terdistribusi</dt><dd class="col-6 fw-bold">{{ Format::kg($stok) }}</dd>
                @endunless
            </dl>
            @if ($cycle->catatan)<p class="small text-muted mt-2 mb-0">{{ $cycle->catatan }}</p>@endif
        </div></div>

        @if ($cycle->isAktif())
            <div class="card shadow-sm mb-3">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-basket me-1"></i>Catat Panen</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('siklus.panen', $cycle) }}">
                        @csrf
                        <x-input name="tanggal_panen" label="Tanggal Panen" type="date" :value="now()->format('Y-m-d')" :required="true" />
                        <x-input name="hasil_panen_kg" label="Hasil Panen (kg)" type="number" step="0.01" :required="true" />
                        <x-input name="harga_jual_per_kg" label="Harga Jual (Rp/kg)" type="number" step="0.01" :value="$cycle->harga_jual_per_kg" :required="true" />
                        <button class="btn btn-success" onclick="return confirm('Tutup siklus dan catat hasil panen?')"><i class="bi bi-check2-circle"></i> Simpan Panen</button>
                    </form>
                </div>
            </div>
        @else
            <a href="{{ route('distribusi.create', ['siklus' => $cycle->id]) }}" class="btn btn-primary mb-3"><i class="bi bi-truck"></i> Catat Distribusi</a>
        @endif
        <a href="{{ route('siklus.index') }}" class="btn btn-outline-secondary">← Kembali</a>
        @if ($cycle->isAktif())<a href="{{ route('siklus.edit', $cycle) }}" class="btn btn-outline-primary">Ubah</a>@endif
    </div>

    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold"><i class="bi bi-graph-up me-1"></i>{{ $cycle->isAktif() ? 'Estimasi Panen' : 'Kondisi Saat Panen' }}</div>
            <div class="card-body">
                <div class="progress mb-2" style="height: 12px"><div class="progress-bar bg-info" style="width: {{ $estimate->progresPersen }}%"></div></div>
                <div class="small text-muted mb-3">Umur {{ $estimate->umurHari }} hari · progres {{ $estimate->progresPersen }}%</div>
                <div class="row g-2 text-center">
                    <div class="col-6 col-md-3"><div class="border rounded p-2"><div class="small text-muted">Bobot rata-rata</div><div class="fw-bold">{{ Format::angka($estimate->bobotSaatIniGram, 1) }} g</div></div></div>
                    <div class="col-6 col-md-3"><div class="border rounded p-2"><div class="small text-muted">Ikan hidup</div><div class="fw-bold">{{ Format::angka($estimate->jumlahHidup) }}</div></div></div>
                    <div class="col-6 col-md-3"><div class="border rounded p-2"><div class="small text-muted">Biomassa</div><div class="fw-bold">{{ Format::kg($estimate->biomassaSaatIniKg, 0) }}</div></div></div>
                    <div class="col-6 col-md-3"><div class="border rounded p-2"><div class="small text-muted">Sisa hari</div><div class="fw-bold">{{ $estimate->sisaHari }}</div></div></div>
                </div>
                <hr>
                <div class="row small">
                    <div class="col-md-4"><span class="text-muted">Estimasi tanggal panen</span><div class="fw-semibold">{{ Format::tanggal($estimate->tanggalPanen) }}</div></div>
                    <div class="col-md-4"><span class="text-muted">Estimasi hasil panen</span><div class="fw-semibold">{{ Format::kg($estimate->biomassaPanenKg, 0) }}</div></div>
                    <div class="col-md-4"><span class="text-muted">Estimasi pendapatan</span><div class="fw-semibold">{{ Format::rupiah($estimate->pendapatan) }}</div></div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-calendar-check me-1"></i>Jadwal Pakan Terbaru</span>
                @if ($cycle->isAktif())
                    <form method="POST" action="{{ route('siklus.generate-pakan', $cycle) }}">@csrf
                        <button class="btn btn-sm btn-outline-primary"><i class="bi bi-magic"></i> Buat Jadwal Hari Ini</button>
                    </form>
                @endif
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($cycle->feedingSchedules as $f)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ Format::tanggal($f->tanggal) }} {{ $f->jam }} · {{ $f->jenis_pakan }} · {{ Format::kg($f->jumlah_kg) }}</span>
                        <x-status-badge :status="$f->status" />
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada jadwal pakan.</li>
                @endforelse
            </ul>
        </div>

        @unless ($cycle->isAktif())
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-semibold"><i class="bi bi-truck me-1"></i>Distribusi Hasil Panen</div>
                <ul class="list-group list-group-flush">
                    @forelse ($cycle->distributions as $d)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span>{{ $d->tujuan }} · {{ Format::kg($d->jumlah_kg) }} · {{ $d->totalNilaiRupiah() }}</span>
                            <x-status-badge :status="$d->status" />
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Belum ada distribusi.</li>
                    @endforelse
                </ul>
            </div>
        @endunless
    </div>
</div>
@endsection
