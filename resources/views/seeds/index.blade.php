@extends('layouts.app')
@section('title', 'Benih Ikan')
@section('content')
@use('App\Support\Format')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:230px" placeholder="Cari nama / spesies / supplier">
        <select name="jenis_air" class="form-select" style="width:150px">
            <option value="">Semua jenis air</option>
            @foreach (\App\Domain\Pond\PondFactory::jenisOptions() as $k => $v)
                <option value="{{ $k }}" @selected(request('jenis_air') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button>
        <a href="{{ route('benih.index') }}" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="{{ route('benih.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Benih</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Nama</th><th>Jenis Air</th><th>Supplier</th><th class="text-end">Harga/ekor</th><th class="text-end">Masa (hari)</th><th class="text-end">Target Bobot</th><th class="text-end">SR</th><th class="text-end">FCR</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($seeds as $seed)
        <tr>
            <td class="fw-semibold">{{ $seed->nama }}<div class="small text-muted fst-italic">{{ $seed->spesies }}</div></td>
            <td>{{ $seed->jenisLabel() }}</td>
            <td>{{ $seed->supplier ?: '—' }}</td>
            <td class="text-end">{{ Format::rupiah($seed->harga_per_ekor) }}</td>
            <td class="text-end">{{ $seed->masa_pemeliharaan_hari }}</td>
            <td class="text-end">{{ Format::angka($seed->target_bobot_panen_g, 0) }} g</td>
            <td class="text-end">{{ Format::angka($seed->target_survival_rate, 0) }}%</td>
            <td class="text-end">{{ Format::angka($seed->target_fcr, 2) }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('benih.edit', $seed) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                @if (auth()->user()->isAdmin())
                    <form method="POST" action="{{ route('benih.destroy', $seed) }}" class="d-inline" onsubmit="return confirm('Hapus benih {{ $seed->nama }}?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data benih.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $seeds->links() }}</div>
@endsection
