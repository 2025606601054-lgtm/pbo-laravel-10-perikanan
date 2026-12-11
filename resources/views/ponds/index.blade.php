@extends('layouts.app')
@section('title', 'Data Kolam')
@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:220px" placeholder="Cari kode / nama / lokasi">
        <select name="jenis" class="form-select" style="width:150px">
            <option value="">Semua jenis</option>
            @foreach (\App\Domain\Pond\PondFactory::jenisOptions() as $k => $v)
                <option value="{{ $k }}" @selected(request('jenis') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select" style="width:150px">
            <option value="">Semua status</option>
            @foreach (\App\Models\Pond::statusOptions() as $k => $v)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="{{ route('kolam.index') }}" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="{{ route('kolam.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kolam</a>
</div>

<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Kode</th><th>Nama</th><th>Jenis</th><th class="text-end">Luas (m²)</th><th class="text-end">Kedalaman (m)</th><th>Status</th><th>Siklus Aktif</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($ponds as $pond)
        <tr>
            <td class="fw-semibold">{{ $pond->kode }}</td>
            <td><a href="{{ route('kolam.show', $pond) }}">{{ $pond->nama }}</a><div class="small text-muted">{{ $pond->lokasi }}</div></td>
            <td>{{ $pond->jenisLabel() }}</td>
            <td class="text-end">{{ \App\Support\Format::angka($pond->luas_m2, 0) }}</td>
            <td class="text-end">{{ \App\Support\Format::angka($pond->kedalaman_m, 1) }}</td>
            <td><x-status-badge :status="$pond->status" /></td>
            <td>{{ $pond->activeCycle ? $pond->activeCycle->fishSeed->nama : '—' }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('kolam.show', $pond) }}" class="btn btn-sm btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                <a href="{{ route('kolam.edit', $pond) }}" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil"></i></a>
                @if (auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('kolam.destroy', $pond) }}" class="d-inline" onsubmit="return confirm('Hapus kolam {{ $pond->nama }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data kolam.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $ponds->links() }}</div>
@endsection
