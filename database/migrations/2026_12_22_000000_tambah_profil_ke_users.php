<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $kolom = [
            'panggilan' => fn (Blueprint $t) => $t->string('panggilan')->nullable(),
            'kelas' => fn (Blueprint $t) => $t->string('kelas')->nullable(),
            'foto' => fn (Blueprint $t) => $t->string('foto')->nullable(),
            'telepon_ortu' => fn (Blueprint $t) => $t->string('telepon_ortu', 20)->nullable(),
            'sandi_diubah_at' => fn (Blueprint $t) => $t->timestamp('sandi_diubah_at')->nullable(),
            'takarir' => fn (Blueprint $t) => $t->boolean('takarir')->default(true),
            'efek_suara' => fn (Blueprint $t) => $t->boolean('efek_suara')->default(false),
            'ukuran_teks' => fn (Blueprint $t) => $t->string('ukuran_teks', 10)->default('sedang'),
        ];
        foreach ($kolom as $nama => $buat) {
            if (! Schema::hasColumn('users', $nama)) {
                Schema::table('users', fn (Blueprint $t) => $buat($t));
            }
        }
    }
};