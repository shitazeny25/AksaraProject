<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('progres_belajar', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('mapel');                       // slug, misal 'matematika'
            $t->string('level', 30);
            $t->unsignedTinyInteger('no');             // nomor materi
            $t->string('nama_mapel');
            $t->string('judul');
            $t->string('url_video')->nullable();
            $t->unsignedInteger('video_detik')->default(0);
            $t->unsignedInteger('video_durasi')->default(0);
            $t->boolean('video_selesai')->default(false);
            $t->unsignedSmallInteger('kuis_selesai')->default(0);
            $t->unsignedSmallInteger('kuis_total')->default(0);
            $t->timestamps();
            $t->unique(['user_id', 'mapel', 'level', 'no']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('progres_belajar');
    }
};
