<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfilPegawaiController extends Controller
{
    public function index(Request $request)
    {
        $pegawai = $request->user()->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        $pegawai->load('kendaraan');

        $daftarKendaraan = Kendaraan::orderBy('nama_kendaraan')->get();

        return view('profil-pegawai.index', compact(
            'pegawai',
            'daftarKendaraan'
        ));
    }

    public function edit(Request $request)
    {
        $pegawai = $request->user()->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        $pegawai->load('kendaraan');

        $daftarKendaraan = Kendaraan::orderBy('nama_kendaraan')->get();

        return view('profil-pegawai.edit', compact(
            'pegawai',
            'daftarKendaraan'
        ));
    }

    public function update(Request $request)
    {
        $pegawai = $request->user()->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        $validated = $request->validate([
            'alamat_rumah' => [
                'nullable',
                'string',
                'max:65535',
            ],
            'jarak_kantor_km' => [
                'nullable',
                'numeric',
                'min:0',
                'max:999999.99',
            ],
            'kendaraan_id' => [
                'nullable',
                Rule::exists('kendaraans', 'id_kendaraan'),
            ],
        ]);

        $pegawai->update([
            'alamat_rumah' => $validated['alamat_rumah'] ?? null,
            'jarak_kantor_km' => $validated['jarak_kantor_km'] ?? null,
            'kendaraan_id' => $validated['kendaraan_id'] ?? null,
        ]);

        return redirect()
            ->route('pegawai.profil.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

        public function updatePassword(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:current_password',
            ],
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama yang kamu masukkan tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        return redirect()
            ->route('pegawai.profil.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
