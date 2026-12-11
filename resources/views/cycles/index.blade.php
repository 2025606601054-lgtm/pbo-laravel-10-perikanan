@extends('layouts.app')
@section('title', 'Siklus Budidaya')
@section('content')
@use('App\Support\Format')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:230px" placeholder="Cari kode / kolam / benih">
        <select name="status" class="form-select" style="width:150px">
            <option value="">Semua status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="panen" @selected(request('status') === 'panen')>Panen</option>
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="{{ route('siklus.index') }}" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="{{ route('siklus.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tebar Benih</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Kode</th><th>Kolam</th><th>Benih</th><th>Tanggal Tebar</th><th class="text-end">Jumlah Tebar</th><th>Status</th><th class="text-end">Hasil Panen</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($cycles as $c)
        <tr>
            <td class="fw-semibold"><a href="{{ route('siklus.show', $c) }}">{{ $c->kode }}</a></td>
            <td>{{ $c->pond->nama }}</td>
            <td>{{ $c->fishSeed->nama }}</td>
            <td>{{ Format::tanggal($c->tanggal_tebar) }}</td>
            <td class="text-end">{{ Format::angka($c->jumlah_tebar) }}</td>
            <td><x-status-badge :status="$c->status" /></td>
            <td class="text-end">{{ $c->hasil_panen_kg ? Format::kg($c->hasil_panen_kg) : '—' }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('siklus.show', $c) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                @if ($c->isAktif())
                    <a href="{{ route('siklus.edit', $c) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                @endif
                @if (auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('siklus.destroy', $c) }}" class="d-inline" onsubmit="return confirm('Hapus siklus {{ $c->kode }} beserta jadwal pakan & distribusinya?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada siklus budidaya.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $cycles->links() }}</div>
@endsection
