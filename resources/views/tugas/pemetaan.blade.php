@extends('layouts.app')
@section('title', 'Halaman 2 — Pemetaan 14 Materi')
@section('content')
@include('tugas._style')
@php($lebar = [12, 28, 42, 38, 32])
<div class="xl-wrap">
    <table class="xl-table" style="width: {{ array_sum(array_map(fn ($c) => $c * 7 + 5, $lebar)) }}px">
        <colgroup>
            @foreach ($lebar as $c)<col style="width: {{ $c * 7 + 5 }}px">@endforeach
        </colgroup>
        <tr><td colspan="5" class="xl-title">{{ $data['judul'] }}</td></tr>
        <tr><td colspan="5" class="xl-gap" style="height: 18px"></td></tr>
        <tr style="height: 26px">
            @foreach ($data['header'] as $h)<th class="xl-head">{{ $h }}</th>@endforeach
        </tr>
        @foreach ($data['baris'] as $i => $baris)
            <tr class="{{ $i % 2 === 0 ? 'xl-odd' : 'xl-even' }}" style="height: 30px">
                <td class="xl-center xl-bold">{{ $baris[0] }}</td>
                <td class="xl-bold">{{ $baris[1] }}</td>
                <td>{{ $baris[2] }}</td>
                <td>{{ $baris[3] }}</td>
                <td>{{ $baris[4] }}</td>
            </tr>
        @endforeach
    </table>
</div>
@endsection
