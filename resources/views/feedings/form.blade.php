@extends('layouts.app')
@section('title', $feeding->exists ? 'Ubah Jadwal Pakan' : 'Tambah Jadwal Pakan')
@section('content')
<div class="card shadow-sm" style="max-width: 760px"><div class="card-body">
    <form method="POST" action="{{ $feeding->exists ? route('jadwal-pakan.update', $feeding) : route('jadwal-pakan.store') }}">
        @csrf
        @if ($feeding->exists) @method('PUT') @endif
        <x-select name="cultivation_cycle_id" label="Siklus Budidaya" :required="true" :value="$feeding->cultivation_cycle_id"
            :options="$cycles->mapWithKeys(fn ($c) => [$c->id => $c->kode.' — '.$c->pond->nama])->all()" />
        <div class="row">
            <div class="col-md-6"><x-input name="tanggal" label="Tanggal" type="date" :value="$feeding->tanggal?->format('Y-m-d')" :required="true" /></div>
            <div class="col-md-6"><x-input name="jam" label="Jam (HH:MM)" type="time" :value="$feeding->jam" :required="true" /></div>
            <div class="col-md-6"><x-input name="jenis_pakan" label="Jenis Pakan" :value="$feeding->jenis_pakan" :required="true" /></div>
            <div class="col-md-6"><x-input name="jumlah_kg" label="Jumlah (kg)" type="number" step="0.01" :value="$feeding->jumlah_kg" :required="true" /></div>
        </div>
        <x-select name="status" label="Status" :required="true" :value="$feeding->status" :options="['menunggu' => 'Menunggu', 'selesai' => 'Selesai']" />
        <x-textarea name="catatan" label="Catatan" :value="$feeding->catatan" rows="2" />
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('jadwal-pakan.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
