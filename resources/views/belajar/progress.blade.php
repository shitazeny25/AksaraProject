@extends('layouts.app')
@section('title', 'Progresku - Aksara')
@section('body', 'siswa')

@section('content')
<link rel="stylesheet" href="{{ asset('css/progres.css') }}">
@php
    // DATA CONTOH, nanti diganti data dari database
    $selesai = 12; $total = 20; $persen = round($selesai / $total * 100);
    $ringkas = [
        ['biru', '🕓', 'Waktu Belajar', '4 jam 25 menit', 'Total minggu ini'],
        ['ungu', '📕', 'Materi Selesai', "$selesai Materi", "Dari $total materi"],
        ['pink', '⭐', 'Kuis Diselesaikan', '8 Kuis', 'Nilai rata-rata 86'],
    ];
    $jam = ['Sen' => 1.42, 'Sel' => 2.3, 'Rab' => 1.82, 'Kam' => 2.93, 'Jum' => 2.06, 'Sab' => 3.4, 'Min' => 1.18];
    $terlama = array_search(max($jam), $jam);
    $namaHari = ['Sen' => 'Senin', 'Sel' => 'Selasa', 'Rab' => 'Rabu', 'Kam' => 'Kamis', 'Jum' => 'Jumat', 'Sab' => 'Sabtu', 'Min' => 'Minggu'];
    $materiJalan = [
        ['biru', 'mtk', 'Matematika', 'Penjumlahan dan Pengurangan', 75, route('belajar.video', ['pemula', 'matematika', 2])],
        ['ungu', 'indo', 'Bahasa Indonesia', 'Membaca dan Memahami Cerita', 45, route('belajar.video', ['menengah', 'bahasa-indonesia', 1])],
    ];
@endphp
<div class="pg">
    <div class="pg-isi">
        <section class="pg-kepala">
            <div>
                <h1>Progres Belajarku</h1>
                <p>Lihat perjalanan dan pencapaian belajarmu di Aksara.</p>
                <div class="pg-total">
                    <div><span>{{ $selesai }} dari {{ $total }} materi selesai</span><span>{{ $persen }}%</span></div>
                    <div class="pg-garis"><i style="width:{{ $persen }}%"></i></div>
                </div>
            </div>
            <img src="{{ asset('images/maskot.png') }}" alt="">
        </section>

        <div class="pg-tiga">
            @foreach ($ringkas as [$warna, $ikon, $judul, $nilai, $ket])
                <section class="pg-kotak pg-{{ $warna }}">
                    <span class="pg-ikon">{{ $ikon }}</span>
                    <div><span>{{ $judul }}</span><strong>{{ $nilai }}</strong><small>{{ $ket }}</small></div>
                </section>
            @endforeach
        </div>

        <section class="pg-grafik">
            <div class="pg-judul">
                <div><h2>Aktivitas Belajar Minggu Ini</h2><p>Durasi belajar harian</p></div>
                <span>⭐ Paling lama: {{ $namaHari[$terlama] }}</span>
            </div>
            <div class="pg-area">
                @foreach ([0, 1, 2, 3] as $g)
                    <div class="pg-skala" style="bottom:{{ $g / 3.5 * 100 }}%"><small>{{ $g }} jam</small></div>
                @endforeach
                <div class="pg-batang">
                    @foreach ($jam as $hari => $j)
                        <div title="{{ $j }} jam">
                            <i class="{{ $hari === $terlama ? 'top' : ($loop->odd ? '' : 'selang') }}" style="height:{{ $j / 3.5 * 100 }}%"></i>
                            <span>{{ $hari }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <h2 class="pg-sub">Progres Materi</h2>
        <p>Pantau materi yang sedang kamu pelajari.</p>
        <div class="pg-dua">
            @foreach ($materiJalan as [$warna, $ikon, $nama, $topik, $p, $link])
                <section class="pg-materi pg-{{ $warna }}">
                    <div class="pg-baris">
                        <span class="pg-ikon"><img src="{{ asset("images/$ikon.png") }}" alt=""></span>
                        <div><h3>{{ $nama }}</h3><span>{{ $topik }}</span></div>
                    </div>
                    <div class="pg-baris">
                        <div class="pg-garis"><i style="width:{{ $p }}%"></i></div>
                        <strong>{{ $p }}%</strong>
                    </div>
                    <a href="{{ $link }}">Lanjut Belajar</a>
                </section>
            @endforeach
        </div>
    </div>
</div>
@endsection