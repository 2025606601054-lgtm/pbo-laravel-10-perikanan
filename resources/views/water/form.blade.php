@extends('layouts.app')
@section('title', $reading->exists ? 'Ubah Pengukuran' : 'Catat Pengukuran Kualitas Air')
@section('content')
<div class="card shadow-sm" style="max-width: 760px"><div class="card-body">
    <form method="POST" action="{{ $reading->exists ? route('kualitas-air.update', $reading) : route('kualitas-air.store') }}">
        @csrf
        @if ($reading->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-6">
                <x-select name="pond_id" label="Kolam" :required="true" :value="$reading->pond_id"
                    :options="$ponds->mapWithKeys(fn ($p) => [$p->id => $p->kode.' — '.$p->nama.' ('.$p->jenisLabel().')'])->all()" />
            </div>
            <div class="col-md-6"><x-input name="tanggal_ukur" label="Waktu Pengukuran" type="datetime-local" :value="$reading->tanggal_ukur?->format('Y-m-d\TH:i')" :required="true" /></div>
            <div class="col-md-4"><x-input name="ph" label="pH" type="number" step="0.01" :value="$reading->ph" :required="true" /></div>
            <div class="col-md-4"><x-input name="suhu" label="Suhu (°C)" type="number" step="0.1" :value="$reading->suhu" :required="true" /></div>
            <div class="col-md-4"><x-input name="oksigen_terlarut" label="Oksigen Terlarut / DO (mg/L)" type="number" step="0.01" :value="$reading->oksigen_terlarut" :required="true" /></div>
            <div class="col-md-6"><x-input name="amonia" label="Amonia (mg/L)" type="number" step="0.001" :value="$reading->amonia" :required="true" /></div>
            <div class="col-md-6"><x-input name="salinitas" label="Salinitas (ppt)" type="number" step="0.1" :value="$reading->salinitas" hint="Wajib diisi untuk kolam air payau." /></div>
        </div>
        <div class="alert alert-info small">Status (baik / waspada / buruk) dihitung otomatis berdasarkan baku mutu jenis kolam yang dipilih.</div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('kualitas-air.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
