@extends('layouts.app')

@section('content')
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
@endsection