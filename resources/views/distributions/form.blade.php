@extends('layouts.app')
@section('title', $distribution->exists ? 'Ubah Distribusi' : 'Catat Distribusi')
@section('content')
@use('App\Support\Format')
<div class="card shadow-sm" style="max-width: 760px"><div class="card-body">
    <form method="POST" action="{{ $distribution->exists ? route('distribusi.update', $distribution) : route('distribusi.store') }}">
        @csrf
        @if ($distribution->exists) @method('PUT') @endif
        <x-select name="cultivation_cycle_id" label="Siklus (sudah dipanen)" :required="true" :value="$distribution->cultivation_cycle_id"
            :options="$cycles->mapWithKeys(fn ($c) => [$c->id => $c->kode.' — '.$c->pond->nama.' (stok '.Format::kg($stok[$c->id]).')'])->all()" />
        <div class="row">
            <div class="col-md-6"><x-input name="tujuan" label="Tujuan / Pembeli" :value="$distribution->tujuan" :required="true" /></div>
            <div class="col-md-6"><x-input name="kota" label="Kota" :value="$distribution->kota" /></div>
            <div class="col-md-4"><x-input name="tanggal_kirim" label="Tanggal Kirim" type="date" :value="$distribution->tanggal_kirim?->format('Y-m-d')" :required="true" /></div>
            <div class="col-md-4"><x-input name="jumlah_kg" label="Jumlah (kg)" type="number" step="0.01" :value="$distribution->jumlah_kg" :required="true" /></div>
            <div class="col-md-4"><x-input name="harga_per_kg" label="Harga (Rp/kg)" type="number" step="0.01" :value="$distribution->harga_per_kg" :required="true" /></div>
        </div>
        <x-select name="status" label="Status" :required="true" :value="$distribution->status" :options="\App\Models\Distribution::statusOptions()" />
        <x-textarea name="catatan" label="Catatan" :value="$distribution->catatan" rows="2" />
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('distribusi.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
