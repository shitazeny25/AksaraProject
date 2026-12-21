<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aksara')</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/aksara.css') }}?v={{ filemtime(public_path('css/aksara.css')) }}">
</head>
<body>
    <header>
        <a href="{{ route('beranda') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="">Aksara</a>
        <nav>
            <a href="{{ route('beranda') }}">Beranda</a>
            <a href="{{ route('beranda') }}#materi">Materi Belajar</a>
            <a href="{{ route('beranda') }}#bantuan">Bantuan</a>
        </nav>
        <div class="aksi">
            @guest
                @unless (request()->routeIs('login'))<a href="{{ route('login') }}" class="pil {{ request()->routeIs('register') ? 'pink' : 'ungu' }}">Masuk</a>@endunless
                @unless (request()->routeIs('register'))<a href="{{ route('register') }}" class="pil pink">Daftar</a>@endunless
            @else
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="pil ungu">Keluar</button></form>
            @endguest
        </div>
    </header>

    <main>@yield('content')</main>

    <footer id="bantuan">
        <div>
            <span class="logo"><img src="{{ asset('images/logo.png') }}" alt="">Aksara</span>
            <p>Belajar lewat video, bermain, dan kuis.</p>
        </div>
        <div><h4>Jelajahi</h4><a href="{{ route('beranda') }}">Beranda</a><a href="{{ route('beranda') }}#materi">Materi Belajar</a></div>
        <div><h4>Tentang Aksara</h4><a href="#">Tentang Kami</a><a href="#">Pusat Bantuan</a></div>
        <small>© {{ date('Y') }} Aksara</small>
    </footer>
</body>
</html>