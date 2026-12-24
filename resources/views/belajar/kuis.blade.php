@extends('layouts.app')
@section('title', 'Kuis - Aksara')
@section('body', 'siswa')

@section('content')
<link rel="stylesheet" href="{{ asset('css/kuis.css') }}">
@php
    $zoom = ['kecil' => .9, 'sedang' => 1, 'besar' => 1.15][auth()->user()->ukuran_teks ?? 'sedang'] ?? 1;

    // level & mapel dibaca dari variabel view, atau dari URL kalau variabelnya tidak ada
    $lv = $level ?? request()->route('level');
    $mp = $mapel ?? request()->route('mapel');
    $no = request()->route('no');

    $progresKuis = \App\Models\ProgresBelajar::where([
        'user_id' => auth()->id(), 'mapel' => $mp, 'level' => $lv, 'no' => $no,
    ])->first();
    $jawabanLama = $progresKuis?->kuis_jawaban ?? [];
@endphp
<div class="kuis" id="layar" style="--zoom: {{ $zoom }}">
    <div class="q-atas">
        <span>{{ $namaMapel }} &nbsp;•&nbsp; Level {{ $info['nomor'] }}</span>
        <div class="q-bar"><i id="isi"></i></div>
        <b id="nomor"></b>
    </div>
    <span class="q-b q-b1">★</span><span class="q-b q-b2">★</span><span class="q-b q-b3">★</span>
    <h1 id="tanya"></h1>
    <p id="pesan" aria-live="polite"></p>
    <div id="pilihan"></div>
    <img src="{{ asset('images/belajar/maskot-kuis.png') }}" alt="">
</div>
<div class="hasil" id="hasil" style="--zoom: {{ $zoom }}" hidden>
    <div class="h-isi">
        <section class="h-skor">
            <div class="h-lingkar"><strong id="nilai"></strong><span>dari 100</span></div>
            <div>
                <h1 id="sapa"></h1>
                <p id="review"></p>
                <p>Jawaban benar <b id="jb"></b> &emsp; Jawaban salah <b id="js"></b></p>
                <small>{{ $namaMapel }} • {{ $materi[request()->route('no') - 1] }}</small>
            </div>
            <img src="{{ asset('images/belajar/maskot-kuis.png') }}" alt="">
        </section>
        <h2>Pembahasan Kuis</h2>
        <div id="bahas"></div>
        <div class="h-aksi">
            <button type="button" onclick="location.reload()">Ulangi Kuis</button>
            <a href="{{ url('/dashboard') }}">Kembali ke Beranda</a>
        </div>
    </div>
</div>
<script>
    const soal = @json($soal);
    const el = id => document.getElementById(id);
    const lama = @json($jawabanLama);
    const jawaban = (lama.length && lama.length < soal.length) ? lama.slice() : [];
    let i = jawaban.length;
    let benar = jawaban.filter((n, k) => n === soal[k][2]).length;

    function simpan() {
        const f = new FormData();
        f.append('_token', '{{ csrf_token() }}');
        f.append('mapel', @json($mp));
        f.append('level', @json($lv));
        f.append('no', @json($no));
        f.append('nama_mapel', @json($namaMapel));
        f.append('judul', @json($materi[$no - 1] ?? ''));
        f.append('total', soal.length);
        jawaban.forEach(n => f.append('jawaban[]', n));
        navigator.sendBeacon('{{ route('belajar.progres-kuis') }}', f);
    }
    const suara = @json((bool) auth()->user()->efek_suara);
    function bunyi(betul) {
        if (!suara) return;
        const a = new AudioContext(), o = a.createOscillator(), g = a.createGain();
        o.frequency.value = betul ? 880 : 220;
        g.gain.value = 0.15;
        o.connect(g).connect(a.destination);
        o.start();
        o.stop(a.currentTime + 0.25);
        o.onended = () => a.close();
    }

    function tampil() {
        const [tanya, pilihan, kunci] = soal[i];
        el('tanya').textContent = tanya;
        el('tanya').className = tanya.length > 14 ? 'panjang' : '';
        el('pesan').textContent = 'Pilih satu jawaban.';
        el('nomor').textContent = `Soal ${i + 1} dari ${soal.length}`;
        el('isi').style.width = (i + 1) / soal.length * 100 + '%';
        el('pilihan').className = pilihan.some(p => String(p).length > 4) ? 'teks' : '';
        el('pilihan').replaceChildren(...pilihan.map((p, n) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.textContent = p;
            b.onclick = () => jawab(n, kunci);
            return b;
        }));
    }

    function jawab(n, kunci) {
        jawaban.push(n);
        simpan();
        bunyi(n === kunci);
        const tombol = [...el('pilihan').children];
        tombol.forEach(b => b.disabled = true);
        tombol[kunci].className = 'benar';
        if (n === kunci) benar++; else tombol[n].className = 'salah';
        const [, , , jelas, pujian, salahMsg] = soal[i];
        el('pesan').textContent = n === kunci
            ? `${pujian || 'Hebat, jawabanmu benar!'} ${jelas || ''}`.trim()
            : `${salahMsg || 'Belum tepat.'} Yang hijau jawabannya. ${jelas || ''}`.trim();
        setTimeout(() => ++i < soal.length ? tampil() : selesai(), 1500);
    }

    function buat(tag, kelas, teks) {
        const e = document.createElement(tag);
        e.className = kelas;
        e.textContent = teks;
        return e;
    }

    function selesai() {
        const nilai = Math.round(benar / soal.length * 100);
        const kategori = nilai >= 80 ? ['Luar biasa', 'Kamu menguasai materi dengan sangat baik. Terus pertahankan semangat belajarmu!']
            : nilai >= 60 ? ['Bagus', 'Usahamu sudah bagus. Pelajari kembali bagian yang masih keliru agar semakin paham.']
            : nilai >= 40 ? ['Terus berlatih', 'Kamu sudah berusaha. Ayo ulangi materi dan coba lagi. Kamu pasti bisa!']
            : ['Ayo belajar lagi', 'Tidak apa-apa jika belum berhasil. Pelajari kembali materi bersama Ara, lalu coba lagi.'];
        el('nilai').textContent = nilai;
        el('sapa').textContent = kategori[0] + ', ' + @json(explode(' ', trim(auth()->user()->name))[0]) + '!';
        el('review').textContent = kategori[1];
        el('jb').textContent = benar;
        el('js').textContent = soal.length - benar;
        el('bahas').replaceChildren(...soal.map(([tanya, pilihan, kunci, jelas, pujian, salahMsg], n) => {
            const betul = jawaban[n] === kunci;
            const kartu = buat('article', '', '');
            const kepala = buat('div', 'h-kepala', '');
            const jawabmu = buat('span', 'h-jawabmu', '');
            jawabmu.append(buat('small', '', 'Jawabanmu'), pilihan[jawaban[n]]);
            kepala.append(
                buat('span', betul ? 'h-tanda' : 'h-tanda salah', betul ? 'Benar' : 'Salah'),
                buat('span', '', `${n + 1}. ${tanya.replace('= ?', '= ' + pilihan[kunci])}`),
                jawabmu
            );
            kartu.append(
                kepala,
                buat('p', 'h-jelas', jelas || `Jawaban yang benar adalah ${pilihan[kunci]}.`),
                buat('p', '', betul ? (pujian || 'Benar! Pertahankan, ya.') : (salahMsg || 'Belum tepat. Yuk, coba lagi!'))
            );
            return kartu;
        }));
        el('layar').hidden = true;
        el('hasil').hidden = false;
        scrollTo(0, 0);
    }

    tampil();
</script>
@endsection