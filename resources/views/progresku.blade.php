@extends('layouts.app')
@section('title', 'Progresku - Aksara')
@section('body', 'siswa')

@section('content')
{{-- Data contoh. Nanti ganti dengan data dari database --}}
@php
    $hari = [['Sen', 1.4], ['Sel', 2.3], ['Rab', 1.8], ['Kam', 2.9], ['Jum', 2.1], ['Sab', 3.4], ['Min', 1.2]];
    $maks = 3.5;
    $terlama = collect($hari)->sortByDesc(1)->first()[0];
    $materi = [
        ['Matematika', 'Penjumlahan dan Pengurangan', 75, 'pg-mtk', '#eef9ff', '#54D1EF'],
        ['Bahasa Indonesia', 'Membaca dan Memahami Cerita', 45, 'pg-indo', '#f5eefe', '#B49DED'],
    ];
@endphp
<div class="wadah">
    <section class="sapa">
        <div class="kiri">
            <h1>Progres Belajarku</h1>
            <p>Lihat perjalanan dan pencapaian belajarmu di Aksara.</p>
            <div class="kotak-progres">
                <div><span>12 dari 20 materi selesai</span><span>60%</span></div>
                <div class="bar pink"><div style="width:60%"></div></div>
            </div>
        </div>
        <span class="bintang b1">★</span><span class="bintang b2">★</span>
        <img src="{{ asset('images/maskot.png') }}" alt="Maskot Aksara">
    </section>

    <section class="statistik">
        <article style="background:#eef9ff"><img src="{{ asset('images/pg-waktu.png') }}" alt=""><div><small>Waktu Belajar</small><strong>4 jam 25 menit</strong><span>Total minggu ini</span></div></article>
        <article style="background:#f5eefe"><img src="{{ asset('images/pg-materi.png') }}" alt=""><div><small>Materi Selesai</small><strong>12 Materi</strong><span>Dari 20 materi</span></div></article>
        <article style="background:#fff0f4"><img src="{{ asset('images/pg-kuis.png') }}" alt=""><div><small>Kuis Diselesaikan</small><strong>8 Kuis</strong><span>Nilai rata-rata 86</span></div></article>
    </section>

    <section class="aktivitas">
        <div class="judul-aktivitas">
            <div><h2>Aktivitas Belajar Minggu Ini</h2><p>Durasi belajar harian</p></div>
            <span class="lencana">★ Paling lama: {{ ['Sen'=>'Senin','Sel'=>'Selasa','Rab'=>'Rabu','Kam'=>'Kamis','Jum'=>'Jumat','Sab'=>'Sabtu','Min'=>'Minggu'][$terlama] }}</span>
        </div>
        <div class="grafik">
            <div class="garis">
                @foreach ([3, 2, 1, 0] as $j)
                    <div style="bottom:{{ $j / $maks * 100 }}%"><span>{{ $j }} jam</span></div>
                @endforeach
            </div>
            <div class="batang">
                @foreach ($hari as $i => [$nama, $jam])
                    <div class="kolom">
                        <div class="isi-kolom"><i style="height:{{ $jam / $maks * 100 }}%;background:{{ $nama === $terlama ? '#FF5C96' : ($i % 2 ? '#B49DED' : '#54D1EF') }}" title="{{ $jam }} jam"></i></div>
                        <span>{{ $nama }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <h2 class="judul-materi">Progres Materi</h2>
    <p class="sub-materi">Pantau materi yang sedang kamu pelajari.</p>
    <section class="progres-materi">
        @foreach ($materi as [$mapel, $topik, $persen, $ikon, $latar, $warna])
            <article style="background:{{ $latar }}">
                <div class="kepala"><img src="{{ asset("images/$ikon.png") }}" alt=""><div><h3>{{ $mapel }}</h3><p>{{ $topik }}</p></div></div>
                <div class="baris-persen">
                    <div class="bar putih"><div style="width:{{ $persen }}%;background:{{ $warna }}"></div></div>
                    <strong>{{ $persen }}%</strong>
                </div>
                <a href="#" class="tombol kecil">Lanjut Belajar</a>
            </article>
        @endforeach
    </section>
</div>
@endsection