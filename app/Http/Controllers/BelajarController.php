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
        abort_unless(isset(self::LEVELS[$level], self::MAPEL[$mapel]), 404);

        return 'Halaman topik ' . self::MAPEL[$mapel] . ' (' . self::LEVELS[$level]['nama'] . ') belum dibuat.';
    }
}