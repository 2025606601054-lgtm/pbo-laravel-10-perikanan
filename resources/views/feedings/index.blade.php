@extends('layouts.app')
@section('title', 'Jadwal Pakan')
@section('content')
@use('App\Support\Format')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:200px" placeholder="Cari siklus / jenis pakan">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control" style="width:160px">
        <select name="status" class="form-select" style="width:140px">
            <option value="">Semua status</option>
            <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
            <option value="selesai" @selected(request('status') === 'selesai')>Selesai</option>
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-funnel"></i> Filter</button>
        <a href="{{ route('jadwal-pakan.index') }}" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="{{ route('jadwal-pakan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Jadwal</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Tanggal</th><th>Jam</th><th>Siklus / Kolam</th><th>Jenis Pakan</th><th class="text-end">Jumlah</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($feedings as $f)
        <tr>
            <td>{{ Format::tanggal($f->tanggal) }}</td>
            <td class="fw-semibold">{{ $f->jam }}</td>
            <td><a href="{{ route('siklus.show', $f->cultivationCycle) }}">{{ $f->cultivationCycle->kode }}</a><div class="small text-muted">{{ $f->cultivationCycle->pond->nama }}</div></td>
            <td>{{ $f->jenis_pakan }}</td>
            <td class="text-end">{{ Format::kg($f->jumlah_kg) }}</td>
            <td><x-status-badge :status="$f->status" /></td>
            <td class="text-end text-nowrap">
                @if ($f->status === 'menunggu')
                    <form method="POST" action="{{ route('jadwal-pakan.selesai', $f) }}" class="d-inline">@csrf @method('PATCH')
                        <button class="btn btn-sm btn-outline-success" title="Tandai selesai"><i class="bi bi-check2"></i></button>
                    </form>
                @endif
                <a href="{{ route('jadwal-pakan.edit', $f) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('jadwal-pakan.destroy', $f) }}" class="d-inline" onsubmit="return confirm('Hapus jadwal pakan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">Belum ada jadwal pakan.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $feedings->links() }}</div>
@endsection
