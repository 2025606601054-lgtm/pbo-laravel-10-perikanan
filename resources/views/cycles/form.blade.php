@extends('layouts.app')
@section('title', $cycle->exists ? 'Ubah Siklus '.$cycle->kode : 'Tebar Benih Baru')
@section('content')
<div class="card shadow-sm" style="max-width: 760px"><div class="card-body">
    <form method="POST" action="{{ $cycle->exists ? route('siklus.update', $cycle) : route('siklus.store') }}">
        @csrf
        @if ($cycle->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-6">
                <x-select name="pond_id" label="Kolam" :required="true" :value="$cycle->pond_id"
                    :options="$ponds->mapWithKeys(fn ($p) => [$p->id => $p->kode.' — '.$p->nama.' ('.$p->jenisLabel().')'])->all()" />
            </div>
            <div class="col-md-6">
                <x-select name="fish_seed_id" label="Benih Ikan" :required="true" :value="$cycle->fish_seed_id"
                    :options="$seeds->mapWithKeys(fn ($s) => [$s->id => $s->nama.' ('.$s->jenisLabel().')'])->all()" />
            </div>
            <div class="col-md-4"><x-input name="tanggal_tebar" label="Tanggal Tebar" type="date" :value="$cycle->tanggal_tebar?->format('Y-m-d')" :required="true" /></div>
            <div class="col-md-4"><x-input name="jumlah_tebar" label="Jumlah Tebar (ekor)" type="number" :value="$cycle->jumlah_tebar" :required="true" /></div>
            <div class="col-md-4"><x-input name="bobot_awal_g" label="Bobot Awal (gram)" type="number" step="0.01" :value="$cycle->bobot_awal_g" :required="true" /></div>
            <div class="col-md-6"><x-input name="harga_jual_per_kg" label="Target Harga Jual (Rp/kg)" type="number" step="0.01" :value="$cycle->harga_jual_per_kg" :required="true" /></div>
        </div>
        <x-textarea name="catatan" label="Catatan" :value="$cycle->catatan" />
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('siklus.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
