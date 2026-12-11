@extends('layouts.app')
@section('title', 'Distribusi Hasil Panen')
@section('content')
@use('App\Support\Format')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:230px" placeholder="Cari tujuan / kota / siklus">
        <select name="status" class="form-select" style="width:150px">
            <option value="">Semua status</option>
            @foreach (\App\Models\Distribution::statusOptions() as $k => $v)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="{{ route('distribusi.index') }}" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="{{ route('distribusi.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Catat Distribusi</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Tanggal Kirim</th><th>Siklus</th><th>Tujuan</th><th class="text-end">Jumlah</th><th class="text-end">Harga/kg</th><th class="text-end">Total</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($distributions as $d)
        <tr>
            <td>{{ Format::tanggal($d->tanggal_kirim) }}</td>
            <td><a href="{{ route('siklus.show', $d->cultivationCycle) }}">{{ $d->cultivationCycle->kode }}</a><div class="small text-muted">{{ $d->cultivationCycle->pond->nama }}</div></td>
            <td class="fw-semibold">{{ $d->tujuan }}<div class="small text-muted">{{ $d->kota }}</div></td>
            <td class="text-end">{{ Format::kg($d->jumlah_kg) }}</td>
            <td class="text-end">{{ Format::rupiah($d->harga_per_kg) }}</td>
            <td class="text-end fw-semibold">{{ $d->totalNilaiRupiah() }}</td>
            <td><x-status-badge :status="$d->status" /></td>
            <td class="text-end text-nowrap">
                <a href="{{ route('distribusi.edit', $d) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('distribusi.destroy', $d) }}" class="d-inline" onsubmit="return confirm('Hapus data distribusi ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data distribusi.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $distributions->links() }}</div>
@endsection
