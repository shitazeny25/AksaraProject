<?php
namespace App\Http\Controllers;

use App\Models\ProgresBelajar;
use Illuminate\Http\Request;

class ProgresController extends Controller
{
    public function simpanVideo(Request $r)
    {
        $d = $r->validate([
            'mapel'      => 'required|string|max:50',
            'level'      => 'required|string|max:30',
            'no'         => 'required|integer|min:1',
            'nama_mapel' => 'required|string|max:100',
            'judul'      => 'required|string|max:150',
            'url_video'  => 'nullable|string|max:255',
            'detik'      => 'required|integer|min:0',
            'durasi'     => 'required|integer|min:0',
            'selesai'    => 'boolean',
        ]);

        $kunci = ['user_id' => $r->user()->id, 'mapel' => $d['mapel'], 'level' => $d['level'], 'no' => $d['no']];
        $lama  = ProgresBelajar::where($kunci)->first();

        ProgresBelajar::updateOrCreate($kunci, [
            'nama_mapel'    => $d['nama_mapel'],
            'judul'         => $d['judul'],
            'url_video'     => $d['url_video'] ?? null,
            'video_detik'   => $d['detik'],
            'video_durasi'  => $d['durasi'],
            'video_selesai' => ($d['selesai'] ?? false) || ($lama?->video_selesai ?? false),
        ]);

        return response()->noContent();
    }

    public function simpanKuis(Request $r)
    {
        $d = $r->validate([
            'mapel'      => 'required|string|max:50',
            'level'      => 'required|string|max:30',
            'no'         => 'required|integer|min:1',
            'nama_mapel' => 'required|string|max:100',
            'judul'      => 'required|string|max:150',
            'total'      => 'required|integer|min:1|max:100',
            'jawaban'    => 'required|array|min:1',
            'jawaban.*'  => 'integer|min:0|max:10',
        ]);

        ProgresBelajar::updateOrCreate(
            ['user_id' => $r->user()->id, 'mapel' => $d['mapel'], 'level' => $d['level'], 'no' => $d['no']],
            [
                'nama_mapel'   => $d['nama_mapel'],
                'judul'        => $d['judul'],
                'kuis_selesai' => count($d['jawaban']),
                'kuis_total'   => $d['total'],
                'kuis_jawaban' => array_map('intval', $d['jawaban']),
            ]
        );

        return response()->noContent();
    }
}