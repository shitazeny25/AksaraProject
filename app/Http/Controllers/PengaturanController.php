<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    public function tampil(Request $r, string $tab)
    {
        return view('pengaturan.index', ['tab' => $tab, 'u' => $r->user()]);
    }

    public function profil(Request $r)
    {
        $u = $r->user();
        $data = $r->validate([
            'name' => 'required|string|max:100',
            'username' => ['required', 'alpha_dash', 'max:30', Rule::unique('users')->ignore($u->id)],
            'panggilan' => 'nullable|string|max:30',
            'kelas' => ['nullable', Rule::in(array_map(fn ($n) => "Kelas $n SD", range(1, 6)))],
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
        unset($data['foto']);

        if ($file = $r->file('foto')) {
            $nama = $file->hashName();
            $file->move(public_path('uploads/foto'), $nama);
            if ($u->foto) {
                File::delete(public_path($u->foto));
            }
            $data['foto'] = "uploads/foto/$nama";
        }
        $u->forceFill($data)->save();

        return back()->with('sukses', 'Profil berhasil disimpan.');
    }

    public function akun(Request $r)
    {
        $data = $r->validate([
            'email' => ['required', 'email', Rule::unique('users')->ignore($r->user()->id)],
            'telepon_ortu' => ['nullable', 'regex:/^\+?[0-9 ]{8,18}$/'],
            'sandi_konfirmasi' => 'required|current_password',
        ]);
        unset($data['sandi_konfirmasi']);
        $r->user()->forceFill($data)->save();

        return back()->with('sukses', 'Akun berhasil disimpan.');
    }

    public function sandi(Request $r)
    {
        $r->validate([
            'sandi_lama' => 'required|current_password',
            'sandi_baru' => 'required|min:8|confirmed',
        ]);
        $r->user()->forceFill([
            'password' => Hash::make($r->sandi_baru),
            'sandi_diubah_at' => now(),
        ])->save();

        return back()->with('sukses', 'Kata sandi berhasil diubah.');
    }

    public function belajar(Request $r)
    {
        $data = $r->validate(['ukuran_teks' => 'required|in:kecil,sedang,besar']);
        $r->user()->forceFill($data + [
            'takarir' => $r->boolean('takarir'),
            'efek_suara' => $r->boolean('efek_suara'),
        ])->save();

        return back()->with('sukses', 'Pengaturan berhasil disimpan.');
    }
}