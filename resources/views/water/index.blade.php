@extends('layouts.app')
@section('title', 'Kualitas Air')
@section('content')
<div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
    <form method="GET" class="d-flex flex-wrap gap-2">
        <select name="pond_id" class="form-select" style="width:200px">
            <option value="">Semua kolam</option>
            @foreach ($ponds as $p)
                <option value="{{ $p->id }}" @selected((string) request('pond_id') === (string) $p->id)>{{ $p->kode }} — {{ $p->nama }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select" style="width:150px">
            <option value="">Semua status</option>
            @foreach (\App\Services\WaterQualityService::statusLabels() as $k => $v)
                <option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-primary"><i class="bi bi-funnel"></i> Filter</button>
        <a href="{{ route('kualitas-air.index') }}" class="btn btn-outline-secondary">Reset</a>
    </form>
    <a href="{{ route('kualitas-air.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Catat Pengukuran</a>
</div>
<div class="card shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
    <thead><tr><th>Waktu</th><th>Kolam</th><th class="text-end">pH</th><th class="text-end">Suhu (°C)</th><th class="text-end">DO (mg/L)</th><th class="text-end">Amonia (mg/L)</th><th class="text-end">Salinitas (ppt)</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
    <tbody>
    @forelse ($readings as $r)
        <tr>
            <td>{{ $r->tanggal_ukur->format('d/m/Y H:i') }}<div class="small text-muted">{{ $r->user?->name }}</div></td>
            <td>{{ $r->pond->nama }}</td>
            <td class="text-end">{{ $r->ph }}</td>
            <td class="text-end">{{ $r->suhu }}</td>
            <td class="text-end">{{ $r->oksigen_terlarut }}</td>
            <td class="text-end">{{ $r->amonia }}</td>
            <td class="text-end">{{ $r->salinitas ?? '—' }}</td>
            <td><x-status-badge :status="$r->status" />@if ($r->status !== 'baik')<div class="small text-muted">{{ $r->catatan_evaluasi }}</div>@endif</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('kualitas-air.edit', $r) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('kualitas-air.destroy', $r) }}" class="d-inline" onsubmit="return confirm('Hapus data pengukuran ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="9" class="text-center text-muted py-4">Belum ada data kualitas air.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $readings->links() }}</div>
@endsection
