@extends('layouts.app')
@section('title', 'Beranda - Aksara')
@section('body', 'siswa')

@section('content')
<div id="loading-aksara" class="overlay-loading">
    <div class="konten-loading">
        <div class="jejak-wrap">
            <!-- Garis putus-putus yang "muncul tergambar" dari kanan ke kiri -->
            <div class="jejak-mask">
                <svg class="jejak-svg" viewBox="0 0 360 120" fill="none">
                    <path d="M 320 65 C 260 15, 220 110, 175 65 C 145 35, 195 15, 165 60 C 130 110, 85 10, 35 65"
                          stroke="#ffbd2e" stroke-width="4" stroke-dasharray="8 10" stroke-linecap="round"/>
                </svg>
            </div>
            <!-- Kunang-kunang terbang dari kanan ke kiri -->
            <div class="kunang-jalan">
                <div class="cahaya-kunang"></div>
                <img src="{{ asset('images/maskot.png') }}" alt="Memuat" class="kunang-loading">
            </div>
        </div>
        <p class="teks-loading">Memuat...</p>
    </div>
</div>

@php
    $nama = explode(' ', trim(auth()->user()->name))[0];

    // video yang belum selesai ditonton (paling baru)
    $lanjutVideo = \App\Models\ProgresBelajar::where('user_id', auth()->id())
        ->where('video_selesai', false)->where('video_detik', '>', 0)
        ->latest('updated_at')->first();

    // kuis yang belum selesai dikerjakan (paling baru)
    $lanjutKuis = \App\Models\ProgresBelajar::where('user_id', auth()->id())
        ->where('kuis_total', '>', 0)->whereColumn('kuis_selesai', '<', 'kuis_total')
        ->latest('updated_at')->first();
@endphp
<div class="wadah">
    <section class="sapa">
        <div>
            <h1>Halo, {{ $nama }}!</h1>
            <p>Mau lanjut belajar atau mencoba topik baru?</p>
            <a href="{{ route('belajar.level') }}" class="tombol kecil">Pilih Materi</a>
        </div>
        <span class="bintang b1">★</span><span class="bintang b2">★</span>
        <img src="{{ asset('images/maskot.png') }}" alt="Maskot Aksara">
    </section>

    <h2>Lanjutkan Belajar</h2>
    @if ($lanjutVideo || $lanjutKuis)
    <div class="lanjut">
        @if ($lanjutVideo)
        <article class="belajar">
            <small>Video <i>•</i> {{ $lanjutVideo->nama_mapel }}</small>
            <h3>{{ $lanjutVideo->judul }}</h3>
            <div class="bar"><div style="width:{{ $lanjutVideo->persenVideo() }}%;background:#54D1EF"></div></div>
            <div class="baris">
                <span>{{ gmdate('i:s', $lanjutVideo->video_detik) }} dari {{ gmdate('i:s', $lanjutVideo->video_durasi) }}</span>
                <a href="{{ $lanjutVideo->url_video ?: route('belajar.level') }}" class="tombol kecil">Lanjut Video</a>
            </div>
        </article>
        @endif

        @if ($lanjutKuis)
        <article class="belajar">
            <small>Kuis <i>•</i> {{ $lanjutKuis->nama_mapel }}</small>
            <h3>{{ $lanjutKuis->judul }}</h3>
            <div class="bar"><div style="width:{{ $lanjutKuis->persenKuis() }}%;background:#B49DED"></div></div>
            <div class="baris">
                <span>{{ $lanjutKuis->kuis_selesai }} dari {{ $lanjutKuis->kuis_total }} soal selesai</span>
                <a href="{{ route('belajar.kuis', [$lanjutKuis->level, $lanjutKuis->mapel, $lanjutKuis->no]) }}" class="tombol kecil ungu-tua">Lanjut Kuis</a>
            </div>
        </article>
        @endif
    </div>
    @else
    <p>Belum ada pembelajaran yang berjalan. Yuk mulai belajar! 🌟</p>
    @endif

    <section class="mulai">
        <span class="bintang b3">★</span>
        <a href="{{ route('belajar.level') }}" class="tombol besar">▶ &nbsp;Mulai Pembelajaran Baru</a>
        <span class="bintang b4">★</span>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const loader = document.getElementById('loading-aksara');
        setTimeout(() => {
            loader.classList.add('hilang');
        }, 1850);
    });
</script>
@endsection