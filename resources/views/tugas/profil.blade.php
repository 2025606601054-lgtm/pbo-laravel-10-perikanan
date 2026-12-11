@extends('layouts.app')
@section('title', 'Halaman 1 — Proyek No. 10')
@section('content')
@include('tugas._style')
@php($lebar = [6, 34, 38, 44, 46, 31, 15, 25, 10, 32, 30, 16, 18, 28])
@php($px = fn ($c) => $c * 7 + 5)
<p class="text-muted small mb-2">Sheet “Daftar 37 Website” — baris No. 10 (nama pada kolom <em>Kelompok Tema</em>: GUSTAVE DEWANGGA).</p>
<div class="xl-wrap">
    <table class="xl-table" style="width: {{ array_sum(array_map($px, $lebar)) }}px">
        <colgroup>
            @foreach ($lebar as $c)<col style="width: {{ $px($c) }}px">@endforeach
        </colgroup>
        <tr><td colspan="14" class="xl-title">{{ $data['judul'] }}</td></tr>
        <tr><td colspan="14" class="xl-subtitle">{{ $data['subjudul'] }}</td></tr>
        <tr><td colspan="14" class="xl-gap" style="height: 14px"></td></tr>
        <tr style="height: 44px">
            @foreach ($data['kolom'] as [$header, $nilai])<th class="xl-head">{{ $header }}</th>@endforeach
        </tr>
        <tr class="xl-even" style="height: 48px">
            @foreach ($data['kolom'] as $i => [$header, $nilai])
                <td class="{{ in_array($i, [0, 2, 12], true) ? 'xl-bold' : '' }} {{ in_array($i, [0, 11, 12], true) ? 'xl-center' : '' }}">
                    @if ($nilai === '' || $nilai === null)<span class="xl-empty">—</span>@else{{ $nilai }}@endif
                </td>
            @endforeach
        </tr>
    </table>
</div>
@endsection
