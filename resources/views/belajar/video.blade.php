@extends('layouts.app')
@section('title', $judul . ' - Aksara')
@section('body', 'siswa')

@section('content')
<link rel="stylesheet" href="{{ asset('css/belajar.css') }}">
<div class="pilih-belajar tema-level">
    <div class="b-isi">
        <div class="pemutar">
            @if ($video)
                <div id="player-yt"></div>
            @else
                <p class="kosong">Video untuk materi ini belum tersedia.<br><a href="{{ route('belajar.kuis', [$level, $mapel, request()->route('no')]) }}">Lanjut ke kuis</a></p>
            @endif
            <div class="kontrol">
                <button id="putar" type="button" @disabled(!$video)>Putar</button>
                <input id="geser" type="range" min="0" max="100" value="0" step="0.1" aria-label="Posisi video" @disabled(!$video)>
                <span id="waktu">00:00 / 00:00</span>
                <button id="cc" type="button" @disabled(!$video)>{{ $video && (auth()->user()->takarir ?? true) ? 'CC aktif' : 'CC mati' }}</button>
            </div>
        </div>
        <h2 class="judul-video">{{ $judul }}</h2>
        <p class="meta">{{ $namaMapel }} <span>•</span> Level {{ $info['nomor'] }} <span class="garis">/</span> Kuis dimulai otomatis setelah video selesai.</p>
    </div>
</div>
@if ($video)
<script src="https://www.youtube.com/iframe_api"></script>
<script>
    let player, ccAktif = @json((bool) (auth()->user()->takarir ?? true));
    const p = document.getElementById('putar'),
          g = document.getElementById('geser'),
          w = document.getElementById('waktu'),
          cc = document.getElementById('cc');
    const jam = d => new Date((d || 0) * 1000).toISOString().slice(14, 19);
    const update = () => {
        if (!player || !player.getDuration) return;
        const cur = player.getCurrentTime() || 0;
        const dur = player.getDuration() || 0;
        g.value = dur ? cur / dur * 100 : 0;
        g.style.setProperty('--p', Math.max(g.value, 1) + '%');
        w.textContent = jam(cur) + ' / ' + jam(dur);
    };

    function onYouTubeIframeAPIReady() {
        player = new YT.Player('player-yt', {
            videoId: @json($video),
            playerVars: {
                controls: 0,
                rel: 0,
                playsinline: 1,
                cc_load_policy: ccAktif ? 1 : 0,
                hl: 'id',
                origin: window.location.origin
            },
            events: {
                onReady: () => {
                    update();
                    setInterval(update, 500);
                },
                onError: e => console.warn('YT Error:', e.data),
                onStateChange: e => {
                    if (e.data === YT.PlayerState.PLAYING && !ccAktif) player.unloadModule('captions');
                    if (e.data === YT.PlayerState.PLAYING) p.textContent = 'Jeda';
                    else if (e.data === YT.PlayerState.PAUSED) p.textContent = 'Putar';
                    else if (e.data === YT.PlayerState.ENDED) {
                        location.href = '{{ route('belajar.kuis', [$level, $mapel, request()->route('no')]) }}';
                    }
                }
            }
        });
    }

    p.onclick = () => {
        if (!player || !player.getPlayerState) return;
        player.getPlayerState() === YT.PlayerState.PLAYING ? player.pauseVideo() : player.playVideo();
    };
    g.oninput = () => {
        if (player && player.getDuration) player.seekTo(g.value / 100 * player.getDuration(), true);
    };
    cc.onclick = () => {
        if (!player) return;
        ccAktif = !ccAktif;
        if (ccAktif) {
            player.loadModule('captions');
            cc.textContent = 'CC aktif';
        } else {
            player.unloadModule('captions');
            cc.textContent = 'CC mati';
        }
    };
</script>
@endif
@endsection