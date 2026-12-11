@extends('layouts.app')
@section('title', 'Halaman 3 — Penilaian & Ringkasan')
@section('content')
@include('tugas._style')
@php($lebar = [32, 12, 48, 4, 42, 16, 14])
@php($px = fn ($c) => $c * 7 + 5)
<div class="xl-wrap">
    <table class="xl-table" style="width: {{ array_sum(array_map($px, $lebar)) }}px">
        <colgroup>
            @foreach ($lebar as $c)<col style="width: {{ $px($c) }}px">@endforeach
        </colgroup>
        <tr><td colspan="7" class="xl-title">{{ $data['judul'] }}</td></tr>
        <tr><td colspan="7" class="xl-gap" style="height: 18px"></td></tr>
        <tr style="height: 24px">
            @foreach ($data['header_nilai'] as $h)<th class="xl-head">{{ $h }}</th>@endforeach
            <th class="xl-gap"></th>
            @foreach ($data['header_kelompok'] as $h)<th class="xl-head">{{ $h }}</th>@endforeach
        </tr>
        @foreach ($data['komponen'] as $i => $k)
            @php($kelas = $i % 2 === 0 ? 'xl-odd' : 'xl-even')
            <tr class="{{ $kelas }}" style="height: 24px">
                <td>{{ $k[0] }}</td>
                <td class="xl-center xl-bold">{{ round($k[1] * 100) }}%</td>
                <td>{{ $k[2] }}</td>
                <td class="xl-gap"></td>
                @if (isset($data['kelompok'][$i]))
                    <td>{{ $data['kelompok'][$i][0] }}</td>
                    <td class="xl-center xl-bold">{{ number_format($data['kelompok'][$i][1], 0, ',', '.') }}</td>
                    <td class="xl-center xl-bold">{{ number_format($data['kelompok'][$i][2], 0, ',', '.') }}</td>
                @else
                    <td class="xl-total" style="text-align: right">{{ $data['total_kelompok'][0] }}</td>
                    <td class="xl-total xl-center">{{ $data['total_kelompok'][1] }}</td>
                    <td class="xl-total xl-center">{{ $data['total_kelompok'][2] }}</td>
                @endif
            </tr>
        @endforeach
        <tr style="height: 24px">
            <td class="xl-total" style="text-align: right">{{ $data['total_nilai'][0] }}</td>
            <td class="xl-total xl-center">{{ round($data['total_nilai'][1] * 100) }}%</td>
            <td class="xl-total xl-note">{{ $data['total_nilai'][2] }}</td>
            <td class="xl-gap"></td><td class="xl-gap"></td><td class="xl-gap"></td><td class="xl-gap"></td>
        </tr>
    </table>
</div>
@endsection
