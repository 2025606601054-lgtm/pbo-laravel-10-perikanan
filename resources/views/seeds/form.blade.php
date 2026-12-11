@extends('layouts.app')
@section('title', $seed->exists ? 'Ubah Benih' : 'Tambah Benih')
@section('content')
<div class="card shadow-sm" style="max-width: 760px"><div class="card-body">
    <form method="POST" action="{{ $seed->exists ? route('benih.update', $seed) : route('benih.store') }}">
        @csrf
        @if ($seed->exists) @method('PUT') @endif
        <div class="row">
            <div class="col-md-6"><x-input name="nama" label="Nama Benih" :value="$seed->nama" :required="true" /></div>
            <div class="col-md-6"><x-input name="spesies" label="Nama Ilmiah" :value="$seed->spesies" /></div>
            <div class="col-md-6"><x-select name="jenis_air" label="Jenis Air" :options="\App\Domain\Pond\PondFactory::jenisOptions()" :value="$seed->jenis_air" :required="true" /></div>
            <div class="col-md-6"><x-input name="supplier" label="Supplier" :value="$seed->supplier" /></div>
            <div class="col-md-6"><x-input name="harga_per_ekor" label="Harga per Ekor (Rp)" type="number" step="0.01" :value="$seed->harga_per_ekor" :required="true" /></div>
            <div class="col-md-6"><x-input name="masa_pemeliharaan_hari" label="Masa Pemeliharaan (hari)" type="number" :value="$seed->masa_pemeliharaan_hari" :required="true" /></div>
            <div class="col-md-4"><x-input name="target_bobot_panen_g" label="Target Bobot Panen (g)" type="number" step="0.01" :value="$seed->target_bobot_panen_g" :required="true" /></div>
            <div class="col-md-4"><x-input name="target_survival_rate" label="Target Survival Rate (%)" type="number" step="0.01" :value="$seed->target_survival_rate" :required="true" /></div>
            <div class="col-md-4"><x-input name="target_fcr" label="Target FCR" type="number" step="0.01" :value="$seed->target_fcr" :required="true" /></div>
        </div>
        <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
        <a href="{{ route('benih.index') }}" class="btn btn-outline-secondary">Batal</a>
    </form>
</div></div>
@endsection
