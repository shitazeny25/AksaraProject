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
            // pemula
            'matematika-pemula-1'       => '-mGRCju4s5M',
            'matematika-pemula-2'       => '',
            'bahasa-indonesia-pemula-1' => 'EZzKFzP9duc',
            'bahasa-indonesia-pemula-2' => '',
            'ipas-pemula-1'             => '1caljTUPBjM',
            'ipas-pemula-2'             => '',
            'bahasa-inggris-pemula-1'   => 'xX8kIKHaOLw',
            'bahasa-inggris-pemula-2'   => '',

            // menengah
            'matematika-menengah-1'       => 'wtF4paobt9o',
            'matematika-menengah-2'       => '',
            'bahasa-indonesia-menengah-1' => '6dr6r-OEayk',
            'bahasa-indonesia-menengah-2' => '',
            'ipas-menengah-1'             => 'LvHnei-uHGU',
            'ipas-menengah-2'             => '',
            'bahasa-inggris-menengah-1'   => '1fsWM58_hUY',
            'bahasa-inggris-menengah-2'   => '',

            // lanjutan
            'matematika-lanjutan-1'       => 'hSaLOL9c5qU',
            'matematika-lanjutan-2'       => '',
            'bahasa-indonesia-lanjutan-1' => 'Ox860KirxMI',
            'bahasa-indonesia-lanjutan-2' => '',
            'ipas-lanjutan-1'             => 'XcjIeXPeTeQ',
            'ipas-lanjutan-2'             => '',
            'bahasa-inggris-lanjutan-1'   => 'VRZHxKUfb0M',
            'bahasa-inggris-lanjutan-2'   => '',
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