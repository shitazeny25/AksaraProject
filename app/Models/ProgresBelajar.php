<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgresBelajar extends Model
{
    protected $table = 'progres_belajar';
    protected $guarded = [];
    protected $casts = ['video_selesai' => 'boolean', 'kuis_jawaban' => 'array'];

    public function persenVideo(): int
    {
        return $this->video_durasi ? min(100, (int) round($this->video_detik / $this->video_durasi * 100)) : 0;
    }

    public function persenKuis(): int
    {
        return $this->kuis_total ? min(100, (int) round($this->kuis_selesai / $this->kuis_total * 100)) : 0;
    }
}