@extends('layouts.app')
@section('title', 'Kuis - Aksara')
@section('body', 'siswa')

@section('content')
<div class="kuis" id="layar">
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
<div class="hasil" id="hasil" hidden>
    <div class="h-isi">
        <section class="h-skor">
            <div class="h-lingkar"><strong id="nilai"></strong><span>dari 100</span></div>
            <div>
                <h1 id="sapa"></h1>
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
<style>
    footer { display: none; }
    .kuis { --u: max(6px, min(1vw, calc((100vh - 92px) / 48.2))); position: relative; overflow: hidden; height: calc(100vh - 92px); min-height: 480px; padding: calc(var(--u) * 3) 7vw 0; text-align: center; font-family: Quicksand, sans-serif; font-weight: 700; color: #47805a;
        background: radial-gradient(ellipse 30% 49% at 85% 100%, #d9f795 99%, transparent 100%), radial-gradient(ellipse 30% 52% at 58% 100%, #d9f795 99%, transparent 100%), radial-gradient(ellipse 52% 59% at 8% 100%, #96e8ce 99%, transparent 100%), #c7f2ff; }
    .kuis * { box-sizing: border-box; }
    .kuis .q-atas { display: flex; flex-direction: row; justify-content: space-between; align-items: center; gap: 16px; margin: 0; font-size: max(14px, calc(var(--u) * 1.8)); }
    .kuis .q-atas b { color: #5e3080; }
    .kuis .q-bar { width: 29.5vw; height: max(10px, var(--u)); margin: 0; padding: 0; border-radius: 20px; background: #ebe4f5; overflow: hidden; }
    .kuis .q-bar i { display: block; height: 100%; border-radius: 20px; background: #ff3880; }
    .kuis h1 { margin: calc(var(--u) * 2.4) auto calc(var(--u) * .6); padding: 0; max-width: 70vw; color: #422860; font-size: calc(var(--u) * 5.6); line-height: 1.2; text-align: center; }
    .kuis h1.panjang { font-size: calc(var(--u) * 3); }
    .kuis p { margin: 0 0 calc(var(--u) * 2); font-size: max(14px, calc(var(--u) * 1.9)); }
    .kuis #pilihan { position: relative; z-index: 1; display: grid; grid-template-columns: repeat(2, calc(var(--u) * 11.6)); justify-content: center; gap: calc(var(--u) * 1.4) calc(var(--u) * 6.3); }
    .kuis button { width: 100%; aspect-ratio: 1; margin: 0; padding: 0; border: 0; border-radius: 50%; background: #fff; color: #5e3080; font: inherit; font-size: calc(var(--u) * 4.4); box-shadow: 0 calc(var(--u) * .5) 0 #80cce0; cursor: pointer; }
    .kuis #pilihan.teks { grid-template-columns: repeat(2, calc(var(--u) * 20)); gap: calc(var(--u) * 1.6) calc(var(--u) * 3); }
    .kuis .teks button { aspect-ratio: auto; border-radius: 50px; min-height: calc(var(--u) * 7); padding: 8px 16px; font-size: max(13px, calc(var(--u) * 1.8)); }
    .kuis button.benar { background: #5eeabc; }
    .kuis button.salah { background: #ffc3d9; }
    .kuis button:focus-visible { outline: 3px solid #5e3080; outline-offset: 3px; }
    .kuis .q-b { position: absolute; color: #ffc53d; line-height: 1; }
    .kuis .q-b1 { left: 21.5%; top: 18%; font-size: calc(var(--u) * 3.6); }
    .kuis .q-b2 { left: 13%; top: 24%; font-size: calc(var(--u) * 7.5); }
    .kuis .q-b3 { left: 19%; top: 44%; font-size: calc(var(--u) * 5); }
    .kuis img { position: absolute; right: 2vw; bottom: 0; width: calc(var(--u) * 29); pointer-events: none; }
    @media (max-aspect-ratio: 1/1) { .kuis { --u: 1.9vw; height: auto; min-height: calc(100vh - 92px); padding-bottom: 46vw; } .kuis .q-b { display: none; } }
    .kuis[hidden], .hasil[hidden] { display: none; }
    .hasil { padding: 40px 0 60px; font-family: Quicksand, sans-serif; font-weight: 700; color: #47805a; background: linear-gradient(#ceedf8, #ffc3d9); }
    .hasil * { box-sizing: border-box; margin: 0; }
    .hasil .h-isi { width: min(92%, 1060px); margin: 0 auto; container-type: inline-size; }
    .hasil .h-skor { position: relative; overflow: hidden; display: flex; align-items: center; gap: 4.5cqw; min-height: 24.4cqw; padding: 3cqw 4.4cqw; border-radius: 3.2cqw; background: linear-gradient(#f4fda8, #e7e0fa); box-shadow: 0 8px 20px #0001; }
    .hasil .h-lingkar { flex: none; width: 18.2cqw; aspect-ratio: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; border-radius: 50%; border: 1.1cqw solid #54d1ef; background: #fff; font-size: max(11px, 2cqw); }
    .hasil .h-lingkar strong { color: #422860; font-size: 6.3cqw; line-height: 1.2; }
    .hasil .h-skor h1 { color: #5e3080; font-size: 4.2cqw; text-align: left; }
    .hasil .h-skor p { color: #422860; font-size: max(12px, 2.3cqw); margin: 1.5cqw 0; }
    .hasil .h-skor p b { margin-left: 1cqw; }
    .hasil .h-skor small { font-size: max(11px, 2cqw); }
    .hasil .h-skor img { position: absolute; right: 3cqw; bottom: 0; width: 25cqw; }
    .hasil h2 { color: #5e3080; text-align: left; font-size: max(24px, 3.4cqw); margin: 4cqw 0 2.5cqw; }
    .hasil article { background: #fff; border-radius: 28px; padding: 24px 32px; margin-bottom: 24px; box-shadow: 0 8px 20px #0001; }
    .hasil .h-kepala { display: flex; flex-wrap: wrap; align-items: center; gap: 24px; color: #5e3080; font-size: max(18px, 3cqw); }
    .hasil .h-tanda { min-width: 112px; padding: 9px; text-align: center; border-radius: 30px; font-size: 18px; color: #47805a; background: #e0fcf2; }
    .hasil .h-tanda.salah { color: #b01e5c; background: #ffe3ee; }
    .hasil .h-jawabmu { margin-left: auto; }
    .hasil .h-jawabmu small { color: #47805a; font-size: 18px; margin-right: 18px; }
    .hasil article p { margin-top: 18px; font-size: 18px; }
    .hasil article p.h-jelas { color: #422860; font-size: 20px; }
    .hasil .h-aksi { display: flex; flex-wrap: wrap; justify-content: center; gap: 24px 32px; margin-top: 40px; }
    .hasil .h-aksi > * { min-width: 280px; padding: 15px 30px; border: 0; border-radius: 50px; font: inherit; font-size: 20px; text-align: center; text-decoration: none; color: #fff; cursor: pointer; }
    .hasil .h-aksi button { background: #5e3080; }
    .hasil .h-aksi a { background: #ff5b96; box-shadow: 0 5px 0 #ff3d80; }
</style>
<script>
    const soal = @json($soal);
    const el = id => document.getElementById(id);
    const jawaban = [];
    let i = 0, benar = 0;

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
        const tombol = [...el('pilihan').children];
        tombol.forEach(b => b.disabled = true);
        tombol[kunci].className = 'benar';
        if (n === kunci) benar++; else tombol[n].className = 'salah';
        el('pesan').textContent = n === kunci ? 'Hebat, jawabanmu benar!' : 'Belum tepat. Yang hijau jawabannya.';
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
        el('nilai').textContent = nilai;
        el('sapa').textContent = (nilai >= 70 ? 'Hebat, ' : 'Semangat, ') + @json(explode(' ', trim(auth()->user()->name))[0]) + '!';
        el('jb').textContent = benar;
        el('js').textContent = soal.length - benar;
        el('bahas').replaceChildren(...soal.map(([tanya, pilihan, kunci, jelas, pujian], n) => {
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
                buat('p', '', betul ? (pujian || 'Benar! Pertahankan, ya.') : 'Belum tepat. Yuk, coba lagi!')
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