<?php

namespace App\Http\Controllers;

class BelajarController extends Controller
{
    private const LEVELS = [
        'pemula'   => ['nomor' => 1, 'nama' => 'Pemula'],
        'menengah' => ['nomor' => 2, 'nama' => 'Menengah'],
        'lanjutan' => ['nomor' => 3, 'nama' => 'Lanjutan'],
    ];

    private const MAPEL = [
        'matematika'       => 'Matematika',
        'bahasa-indonesia' => 'Bahasa Indonesia',
        'ipas'             => 'IPAS',
        'bahasa-inggris'   => 'Bahasa Inggris',
    ];

    public function level()
    {
        return view('belajar.level', ['levels' => self::LEVELS]);
    }

    public function mapel(string $level)
    {
        abort_unless(isset(self::LEVELS[$level]), 404);

        return view('belajar.mapel', ['level' => $level, 'mapel' => self::MAPEL]);
    }

    public function topik(string $level, string $mapel)
    {
        return view('belajar.topik', $this->data($level, $mapel));
    }

    public function video(string $level, string $mapel, int $no)
    {
        $data = $this->data($level, $mapel);
        abort_unless(isset($data['materi'][$no - 1]), 404);

        $daftarVideo = [
            // Format: 'mapel-level-no' => 'ID_YOUTUBE'
            'matematika-pemula-1'       => 'ISI_ID_YOUTUBE_DI_SINI',
            'matematika-pemula-2'       => '',
            'bahasa-indonesia-pemula-1' => '',
            'ipas-pemula-1'             => 'hUb2_HFrY8s',
            'bahasa-inggris-pemula-1'   => 'HiIOo_KqgQo',
            // ... lanjutkan sampai 24 video
        ];

        $key = "{$mapel}-{$level}-{$no}";
        $video = $daftarVideo[$key] ?? null;

        return view('belajar.video', $data + [
            'judul' => $data['materi'][$no - 1],
            'video' => !empty($video) ? $video : null,
        ]);
    }

    public function kuis(string $level, string $mapel, int $no)
    {
        $data = $this->data($level, $mapel);
        $soal = config("soal.$mapel.$level")[$no - 1] ?? null;
        abort_unless($soal, 404);

        return view('belajar.kuis', $data + ['soal' => $soal]);
    }

    private function data(string $level, string $mapel): array
    {
        abort_unless(isset(self::LEVELS[$level], self::MAPEL[$mapel]), 404);

        return [
            'level'     => $level,
            'mapel'     => $mapel,
            'info'      => self::LEVELS[$level],
            'namaMapel' => self::MAPEL[$mapel],
            'materi'    => config("materi.$mapel.$level"),
        ];
    }
}