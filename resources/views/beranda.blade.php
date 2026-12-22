@extends('layouts.app')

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

<div class="panggung beranda">
    <img class="maskot-hp" src="{{ asset('images/maskot.png') }}" alt="Maskot kunang-kunang Aksara">
<section class="hero">
    <div class="isi">
        <h1>Halo!</h1>
        <p class="sub">Siap belajar bersama Aksara?</p>
        @guest
            <a href="{{ route('belajar.level') }}" class="tombol">Siap! Ayo Mulai</a>
            <p>Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk di sini</a></p>
        @else
            <a href="{{ route('dashboard') }}" class="tombol">Lanjut Belajar</a>
        @endguest
    </div>
</section>

<section class="blok">
    <h2>Pilihan Level</h2>
    <div class="grid tiga">
        @foreach ([['Pemula','#e0f9ee'], ['Menengah','#fff3cf'], ['Lanjutan','#efe5fd']] as $i => [$nama, $warna])
            <article class="kartu">
                <div class="atas" style="background:{{ $warna }}">
                    <span class="bintang">{{ str_repeat('★', $i + 1) }}</span>
                    <h3>Level {{ $i + 1 }}</h3>
                </div>
                <p>{{ $nama }}</p>
            </article>
        @endforeach
    </div>

    <h2 id="materi">Pilihan Mata Pelajaran</h2>
    <div class="grid empat">
        @foreach ([['mtk','Matematika','#e7f8fe'], ['indo','Bahasa Indonesia','#f3effd'], ['ipas','IPAS','#e0fcf2'], ['inggris','Bahasa Inggris','#ffeaf3']] as [$ikon, $nama, $warna])
            <article class="kartu">
                <div class="atas" style="background:{{ $warna }}"><img src="{{ asset("images/$ikon.png") }}" alt=""></div>
                <p>{{ $nama }}</p>
            </article>
        @endforeach
    </div>

    <div class="cara">
        <h2>Cara belajar di Aksara</h2>
        <ol><li>Tonton video</li><li>Coba kuis</li><li>Baca pembahasan</li></ol>
    </div>
</section>
</div>

<style>
    .overlay-loading {
        position: fixed;
        inset: 0;
        z-index: 9999;
        display: grid;
        place-items: center;
        background: #3a2b56;
        transition: opacity 0.4s ease, visibility 0.4s ease;
    }
    .overlay-loading.hilang {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
    }
    .konten-loading {
        text-align: center;
    }
    .jejak-wrap {
        position: relative;
        width: 360px; /* dikunci 360px agar koordinat path SVG & kunang-kunang 100% pas */
        height: 120px;
        margin: 0 auto 8px;
        transform-origin: center;
    }
    /* Biar tetap proporsional di layar HP */
    @media (max-width: 400px) {
        .jejak-wrap {
            transform: scale(0.82);
        }
    }
    .jejak-mask {
        width: 100%;
        height: 100%;
        clip-path: inset(0 0 0 88%);
        animation: gambarGaris 1.6s linear forwards;
        will-change: clip-path;
        animation: gambarGaris 1.6s linear 0.1s forwards;
    }
    .jejak-svg {
        width: 100%;
        height: 100%;
        display: block;
    }
    /* Kunang-kunang mengikuti jalur garis putus-putus */
    .kunang-jalan {
        position: absolute;
        left: 0;
        top: 0;
        width: 56px;
        height: 56px;
        offset-path: path("M 320 65 C 260 15, 220 110, 175 65 C 145 35, 195 15, 165 60 C 130 110, 85 10, 35 65");
        offset-distance: 0%;
        offset-rotate: auto 180deg;
        animation: ikutJalur 1.6s linear 0.1s forwards;
        will-change: offset-distance, transform;
    }
    .cahaya-kunang {
        position: absolute;
        inset: -18px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(244, 251, 166, 0.75) 0%, rgba(255, 189, 46, 0) 70%);
        pointer-events: none;
    }
    .kunang-loading {
        position: relative;
        width: 56px;
        height: 56px;
        object-fit: contain;
    }
    .teks-loading {
        color: #fff;
        font-size: 1.15rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }
    @keyframes gambarGaris {
        from { clip-path: inset(0 0 0 88%); }
        to   { clip-path: inset(0 0 0 0%); }
    }
    @keyframes ikutJalur {
        from { offset-distance: 0%; }
        to   { offset-distance: 100%; }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const loader = document.getElementById('loading-aksara');
        setTimeout(() => {
            loader.classList.add('hilang');
        }, 1850);
    });
</script>
@endsection