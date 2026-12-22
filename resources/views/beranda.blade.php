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

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const loader = document.getElementById('loading-aksara');
        setTimeout(() => {
            loader.classList.add('hilang');
        }, 1850);
    });
</script>
@endsection