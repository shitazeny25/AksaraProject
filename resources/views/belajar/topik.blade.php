@extends('layouts.app')
@section('title', $namaMapel . ' - Aksara')
@section('body', 'siswa')

@section('content')
<link rel="stylesheet" href="{{ asset('css/belajar.css') }}">
@php
    $folder = ['matematika' => 'mtk', 'bahasa-indonesia' => 'indonesia', 'ipas' => 'ipas', 'bahasa-inggris' => 'inggris'][$mapel];
    $judulIkon = ['ipas' => 'ipas', 'bahasa-inggris' => 'inggris'][$mapel] ?? null;
    $warna = [1 => [0, 1], 2 => [1, 2], 3 => [2, 3]][$info['nomor']];
@endphp
<div class="pilih-belajar tema-{{ $mapel }}">
    <div class="b-isi">
        <h1>
            @if ($judulIkon)<img src="{{ asset('images/'.$judulIkon.'.png') }}" alt="">@endif
            {{ $namaMapel }}
        </h1>
        <p class="level-info">Level {{ $info['nomor'] }} - {{ $info['nama'] }} {{ str_repeat('⭐', $info['nomor']) }}</p>
        <p class="sub">Pilih Jenis Pembelajaran</p>

        @foreach ($materi as $i => $judul)
            {{-- Nama file ikon sama dengan judul, ":" diganti "_" --}}
            @php $ikon = 'Ikon • ' . str_replace(':', '_', $judul) . '.png'; @endphp
            <section class="pl-topik">
                <div class="art" style="background-image:url('{{ asset('images/belajar/kartu-topik.png') }}'); background-position:0 {{ $warna[$i] / 3 * 100 }}%"></div>
                <img class="ikon" style="object-fit:contain" src="{{ asset('images/'.$folder.'/'.rawurlencode($ikon)) }}" alt="">
                <div class="teks">
                    <span>Pembelajaran {{ $i + 1 }}</span>
                    <h2>{{ $judul }}</h2>
                </div>
                <a class="tonton" href="{{ route('belajar.video', [$level, $mapel, $i + 1]) }}">▶ Tonton Video</a>
            </section>
        @endforeach
    </div>
</div>
@endsection