@extends('layouts.app')
@section('title', 'Pilih Mata Pelajaran - Aksara')
@section('body', 'siswa')

@section('content')
<link rel="stylesheet" href="{{ asset('css/belajar.css') }}">
<div class="belajar tema-mapel">
    <div class="b-isi">
        <h1>Pilih Mata Pelajaran</h1>
        <p class="sub">Kamu mau belajar apa hari ini?</p>
    @foreach ($mapel as $slug => $nama)
        <section class="kartu mapel {{ $slug }}">
            <img src="{{ asset('images/'.['matematika' => 'mtk', 'bahasa-indonesia' => 'indo', 'ipas' => 'ipas', 'bahasa-inggris' => 'inggris'][$slug].'.png') }}" alt="">
            <div>
                <h2>{{ $nama }}</h2>
                <a class="b-tombol" href="{{ route('belajar.topik', [$level, $slug]) }}">Pilih Topik Pembelajaran</a>
            </div>
        </section>
    @endforeach
    </div>
</div>
@endsection