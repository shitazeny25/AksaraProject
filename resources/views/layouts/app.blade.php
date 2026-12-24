<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Aksara')</title>
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/aksara.css') }}?v={{ filemtime(public_path('css/aksara.css')) }}">
</head>
<body class="@yield('body')">
    <header>
        <a href="{{ route('beranda') }}" class="logo"><img src="{{ asset('images/logo.png') }}" alt="">Aksara</a>
        <nav>
            <a href="{{ auth()->check() ? route('dashboard') : route('beranda') }}">Beranda</a>
            <a href="{{ route('beranda') }}#materi">Materi Belajar</a>
            @auth<a href="{{ route('progresku') }}">Progresku</a>@endauth
            <a href="#bantuan">Bantuan</a>
        </nav>
        <div class="aksi">
            @guest
                @unless (request()->routeIs('login'))<a href="{{ route('login') }}" class="pil {{ request()->routeIs('register') ? 'pink' : 'ungu' }}">Masuk</a>@endunless
                @unless (request()->routeIs('register'))<a href="{{ route('register') }}" class="pil pink">Daftar</a>@endunless
            @else
            @php
                $u = auth()->user();
                $fotoNav = $u->foto
                    ? asset($u->foto) . '?v=' . optional($u->updated_at)->timestamp
                    : asset('images/avatar.png');
            @endphp
                <div class="profil">
                    <button type="button" class="avatar-btn" id="btnProfil" aria-label="Menu profil" aria-expanded="false">
                        <img src="{{ $fotoNav }}" alt="">
                    </button>
                    <div class="menu-profil" id="menuProfil" hidden>
                        <div class="menu-atas">
                            <img src="{{ $fotoNav }}" alt="">
                            <div><strong>{{ auth()->user()->name }}</strong><span>{{ '@'.auth()->user()->username }}</span></div>
                        </div>
                        <a href="{{ route('pengaturan', 'profil') }}"><img src="{{ asset('images/ikon-profil.png') }}" alt="">Profil</a>
                        <a href="{{ route('pengaturan', 'akun') }}"><img src="{{ asset('images/ikon-akun.png') }}" alt="">Akun</a>
                        <a href="{{ route('pengaturan', 'belajar') }}"><img src="{{ asset('images/ikon-pengaturan.png') }}" alt="">Pengaturan</a>
                        <button type="button" class="keluar" id="btnKeluar"><img src="{{ asset('images/ikon-keluar.png') }}" alt="">Keluar</button>
                    </div>
                </div>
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

    @auth
    <div class="overlay" id="modalKeluar" hidden>
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="judulKeluar">
            <img src="{{ asset('images/ikon-keluar-besar.png') }}" alt="">
            <h3 id="judulKeluar">Yakin ingin keluar?</h3>
            <p>Kamu bisa masuk lagi untuk melanjutkan belajar.</p>
            <div class="modal-aksi">
                <button type="button" class="tidak" id="btnTidak">Tidak</button>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="ya">Ya, Keluar</button></form>
            </div>
        </div>
    </div>
    <script>
        const menu = document.getElementById('menuProfil'), tombol = document.getElementById('btnProfil'),
              modal = document.getElementById('modalKeluar');
        tombol.addEventListener('click', e => {
            e.stopPropagation();
            menu.hidden = !menu.hidden;
            tombol.setAttribute('aria-expanded', !menu.hidden);
        });
        document.addEventListener('click', e => { if (!menu.contains(e.target)) menu.hidden = true; });
        document.getElementById('btnKeluar').addEventListener('click', () => { menu.hidden = true; modal.hidden = false; });
        document.getElementById('btnTidak').addEventListener('click', () => modal.hidden = true);
        modal.addEventListener('click', e => { if (e.target === modal) modal.hidden = true; });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') { modal.hidden = true; menu.hidden = true; } });
    </script>
    @endauth
</body>
</html>