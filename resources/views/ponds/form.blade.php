@extends('layouts.app')
@section('title', $pond->exists ? 'Ubah Kolam' : 'Tambah Kolam')
@section('content')
<div class="card shadow-sm" style="max-width: 760px"><div class="card-body">
    <form method="POST" action="{{ $pond->exists ? route('kolam.update', $pond) : route('kolam.store') }}">
        @csrf
        @if ($pond->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-4"><x-input name="kode" label="Kode Kolam" :value="$pond->kode" :required="true" /></div>
            <div class="col-md-8"><x-input name="nama" label="Nama Kolam" :value="$pond->nama" :required="true" /></div>
            <div class="col-md-6"><x-select name="jenis" label="Jenis Kolam" :options="\App\Domain\Pond\PondFactory::jenisOptions()" :value="$pond->jenis" :required="true" /></div>
            <div class="col-md-6"><x-select name="status" label="Status" :options="\App\Models\Pond::statusOptions()" :value="$pond->status" :required="true" /></div>
            <div class="col-md-6"><x-input name="luas_m2" label="Luas (m²)" type="number" step="0.01" :value="$pond->luas_m2" :required="true" /></div>
            <div class="col-md-6"><x-input name="kedalaman_m" label="Kedalaman (m)" type="number" step="0.01" :value="$pond->kedalaman_m" :required="true" /></div>
        </div>
        <x-input name="lokasi" label="Lokasi" :value="$pond->lokasi" />
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('kolam.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
