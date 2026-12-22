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
                    @auth
                        <a class="b-tombol" href="{{ route('belajar.mapel', $slug) }}">Mulai Sekarang</a>
                    @else
                        <button type="button" class="b-tombol b-terkunci" onclick="bukaModalGembok()">
                            🔒 Terkunci
                        </button>
                    @endauth
                </div>
                <img src="{{ asset('images/belajar/maskot-'.$slug.'.png') }}" alt="">
            </section>
        @endforeach
    </div>
</div>

@guest
<div id="modal-gembok" class="overlay-gembok" hidden>
    <div class="kartu-gembok">
        <button type="button" class="tutup-modal" onclick="tutupModalGembok()">×</button>
        <div class="header-gembok">
            <span class="bintang-kiri">★</span>
            <img src="{{ asset('images/maskot.png') }}" alt="Ara" class="maskot-modal">
            <span class="ikon-gembok">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="#5D3180">
                    <path d="M18 8h-1V6c0-2.76-2.24-5-5-5S7 3.24 7 6v2H6c-1.1 0-2 .9-2 2v10c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V10c0-1.1-.9-2-2-2zM9 6c0-1.66 1.34-3 3-3s3 1.34 3 3v2H9V6z"/>
                </svg>
            </span>
            <span class="bintang-kanan">★</span>
        </div>
        <h3>Yuk, buka gemboknya!</h3>
        <p>Daftar atau masuk dulu supaya kamu bisa mulai belajar dan progresmu tersimpan.</p>
        <a href="{{ route('register') }}" class="btn-daftar">Daftar Gratis</a>
        <a href="{{ route('login') }}" class="btn-masuk">Masuk</a>
        <button type="button" class="btn-nanti" onclick="tutupModalGembok()">Nanti dulu</button>
    </div>
</div>

<script>
    const modalGembok = document.getElementById('modal-gembok');
    const bukaModalGembok = () => modalGembok.hidden = false;
    const tutupModalGembok = () => modalGembok.hidden = true;
    modalGembok.addEventListener('click', (e) => {
        if (e.target === modalGembok) tutupModalGembok();
    });
</script>
@endguest
@endsection