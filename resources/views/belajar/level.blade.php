@extends('layouts.app')
@section('title', 'Pilih Level - Aksara')
@section('body', 'siswa')

@section('content')
<link rel="stylesheet" href="{{ asset('css/belajar.css') }}">
<div class="pilih-belajar tema-level">
    <div class="b-isi">
        <h1>Pilih Level</h1>
        <p class="sub">Sesuai Kemampuan Belajarmu</p>
    @foreach ($levels as $slug => $l)
        <section class="pl-kartu pl-level {{ $slug }}">
            <div>
                <span>Level {{ $l['nomor'] }} {{ str_repeat('⭐', $l['nomor']) }}</span>
                <h2>{{ $l['nama'] }}</h2>
                <a class="b-tombol" href="{{ route('belajar.mapel', $slug) }}">Mulai Sekarang</a>
            </div>
            <img src="{{ asset('images/belajar/maskot-'.$slug.'.png') }}" alt="">
        </section>
    @endforeach
    </div>
</div>
@endsection