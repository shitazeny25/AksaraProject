@extends('layouts.app')
@section('title', 'Masuk - Aksara')

@section('content')
<div class="panggung akun">
    <img class="maskot-hp" src="{{ asset('images/maskot.png') }}" alt="">
<section class="hero">
    <div class="isi">
        <h1>Yuk, Masuk!</h1>
        <p class="sub">Siap lanjut belajar bersama Aksara?</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            @if ($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
            <input name="login" value="{{ old('login') }}" placeholder="Email atau Username" aria-label="Email atau Username" required>
            <input type="password" name="password" placeholder="Password" aria-label="Password" required>
            <button class="tombol">Masuk Sekarang</button>
        </form>
        <p>Belum punya akun? <a href="{{ route('register') }}" class="link">Daftar gratis</a></p>
    </div>
</section>
</div>
@endsection