@extends('layouts.app')
@section('title', 'Pengaturan - Aksara')
@section('body', 'siswa')

@section('content')
<link rel="stylesheet" href="{{ asset('css/pengaturan.css') }}">
@php $foto = asset($u->foto ?: 'images/avatar.png'); @endphp
<div class="st">
    <aside>
        <img class="st-foto" src="{{ $foto }}" alt="">
        <h3>{{ $u->panggilan ?: explode(' ', $u->name)[0] }}</h3>
        @if ($u->username)<p>{{ '@'.$u->username }}</p>@endif
        <hr>
        @foreach (['profil' => ['Profil', 'profil'], 'akun' => ['Akun', 'akun'], 'belajar' => ['Pengaturan', 'pengaturan']] as $k => [$label, $ikon])
            <a href="{{ route('pengaturan', $k) }}" @class(['aktif' => $tab === $k])><img src="{{ asset("images/ikon-$ikon.png") }}" alt="">{{ $label }}</a>
        @endforeach
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="st-keluar"><img src="{{ asset('images/ikon-keluar.png') }}" alt="">Keluar</button>
        </form>
    </aside>
    <main>
        @if (session('sukses'))<div class="st-info">{{ session('sukses') }}</div>@endif
        @if ($errors->any())<div class="st-info st-gagal">{{ $errors->first() }}</div>@endif

        @if ($tab === 'profil')
            <h1>Edit Profil</h1><p>Pilih foto dan nama yang ingin kamu tampilkan.</p><hr>
            <form method="POST" action="{{ route('pengaturan.profil') }}" enctype="multipart/form-data">@csrf
                <div class="st-baris">
                    <img class="st-foto" id="pratinjau" src="{{ $foto }}" alt="">
                    <label class="st-tombol">Ubah Foto 📷
                        <input type="file" name="foto" accept="image/png,image/jpeg,image/webp" hidden onchange="if (this.files[0]) pratinjau.src = URL.createObjectURL(this.files[0])">
                    </label>
                </div>
                <div class="st-dua">
                    <label>Nama lengkap<input name="name" value="{{ old('name', $u->name) }}" required></label>
                    <label>Nama pengguna<input name="username" value="{{ old('username', $u->username) }}"></label>
                    <label>Nama panggilan<input name="panggilan" value="{{ old('panggilan', $u->panggilan) }}"></label>
                    <label>Kelas<select name="kelas">
                        <option value="">Pilih kelas</option>
                        @for ($n = 1; $n <= 6; $n++)
                            <option @selected(old('kelas', $u->kelas) === "Kelas $n SD")>Kelas {{ $n }} SD</option>
                        @endfor
                    </select></label>
                </div>
        @elseif ($tab === 'akun')
            <h1>Akun dan Keamanan</h1><p>Minta bantuan orang tua saat mengubah informasi akun.</p><hr>
            <form method="POST" action="{{ route('pengaturan.akun') }}">@csrf
                <label>✉️ Email orang tua atau wali<input type="email" name="email" value="{{ old('email', $u->email) }}" required></label>
                <label>📞 Nomor telepon orang tua atau wali<input type="tel" name="telepon_ortu" value="{{ old('telepon_ortu', $u->telepon_ortu) }}" placeholder="+62"></label>
                <label>Kata sandi saat ini (untuk menyimpan)<input type="password" name="sandi_konfirmasi" required></label>
                <div class="st-baris">
                    <div><b>🔒 Kata sandi</b><br><small>{{ $u->sandi_diubah_at ? 'Terakhir diubah '.\Carbon\Carbon::parse($u->sandi_diubah_at)->locale('id')->diffForHumans() : 'Belum pernah diubah' }}</small></div>
                    <button type="button" class="st-tombol st-kanan" onclick="formSandi.hidden = !formSandi.hidden">Ubah Kata Sandi</button>
                </div>
        @else
            <h1>Pengaturan Belajar</h1><p>Sesuaikan tampilan dan suara agar kamu nyaman belajar.</p><hr>
            <form method="POST" action="{{ route('pengaturan.belajar') }}">@csrf
                @foreach (['takarir' => ['🎬 Takarir video', 'Tampilkan teks percakapan saat video diputar.'], 'efek_suara' => ['🔊 Efek suara', 'Putar suara saat menjawab kuis.']] as $k => [$judul, $ket])
                    <label class="st-baris st-saklar">
                        <span><b>{{ $judul }}</b><br><small>{{ $ket }}</small></span>
                        <input type="checkbox" role="switch" name="{{ $k }}" value="1" @checked($u->$k)>
                    </label>
                @endforeach
                <label class="st-baris">
                    <span><b>🔠 Ukuran teks</b><br><small>Pilih ukuran tulisan untuk kuis.</small></span>
                    <select name="ukuran_teks" class="st-kanan st-pilih">
                        @foreach (['kecil', 'sedang', 'besar'] as $s)
                            <option value="{{ $s }}" @selected(($u->ukuran_teks ?? 'sedang') === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                </label>
        @endif
                <div class="st-aksi">
                    <a class="st-tombol" href="{{ route('pengaturan', $tab) }}">Batal</a>
                    <button class="st-simpan">Simpan Perubahan</button>
                </div>
            </form>

        @if ($tab === 'akun')
            <form id="formSandi" method="POST" action="{{ route('pengaturan.sandi') }}" @if (! $errors->hasAny(['sandi_lama', 'sandi_baru'])) hidden @endif>@csrf
                <hr>
                <label>Kata sandi lama<input type="password" name="sandi_lama" required></label>
                <label>Kata sandi baru (minimal 8 karakter)<input type="password" name="sandi_baru" required minlength="8"></label>
                <label>Ulangi kata sandi baru<input type="password" name="sandi_baru_confirmation" required></label>
                <div class="st-aksi"><button class="st-simpan">Ganti Kata Sandi</button></div>
            </form>
        @endif
    </main>
</div>
@endsection