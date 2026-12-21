@extends('layouts.app')
@section('title', 'Daftar - Aksara')

@section('content')
<div class="panggung akun">
    <img class="maskot-hp" src="{{ asset('images/maskot.png') }}" alt="">
<section class="hero">
    <div class="isi">
        <h1>Yuk, Daftar!</h1>
        <p class="sub">Buat akun untuk mulai belajar!</p>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            @if ($errors->any())<p class="error">{{ $errors->first() }}</p>@endif
            <input name="name" value="{{ old('name') }}" placeholder="Nama Lengkap" aria-label="Nama Lengkap" required>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" aria-label="Email" required>
            <input type="password" name="password" placeholder="Password" aria-label="Password" required>
            <button class="tombol">Daftar Sekarang</button>
        </form>
        <p>Sudah punya akun? <a href="{{ route('login') }}" class="link">Masuk di sini</a></p>
    </div>
</section>
</div>
@endsection