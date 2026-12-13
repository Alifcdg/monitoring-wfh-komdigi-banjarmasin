<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    // Menampilkan seluruh data pegawai
    public function index(Request $request)
    {
        $query = Pegawai::query();

        // Pencarian berdasarkan nama atau NIP
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan status pegawai
        if ($request->filled('status')) {
            $query->where('status_pegawai', $request->status);
        }

        $pegawai = $query
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $totalPegawai = Pegawai::count();

        $totalPegawaiAktif = Pegawai::where(
            'status_pegawai',
            'Aktif'
        )->count();

        return view('admin.pegawai.index', compact(
            'pegawai',
            'totalPegawai',
            'totalPegawaiAktif'
        ));
    }

    // Menampilkan form tambah pegawai
    public function create()
    {
        return view('admin.pegawai.create');
    }

    // Menyimpan data pegawai baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip' => [
                'nullable',
                'string',
                'max:30',
                'unique:pegawais,nip',
            ],
            'nama' => [
                'required',
                'string',
                'max:150',
            ],
            'jabatan' => [
                'nullable',
                'string',
                'max:100',
            ],
            'unit_kerja' => [
                'nullable',
                'string',
                'max:100',
            ],
            'status_pegawai' => [
                'required',
                'string',
                'max:20',
            ],
        ]);

        Pegawai::create($validated);

        return redirect()
            ->route('admin.pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    // Menampilkan detail pegawai
    public function show(Pegawai $pegawai)
    {
        return view('admin.pegawai.show', compact('pegawai'));
    }

    // Menampilkan form edit pegawai
    public function edit(Pegawai $pegawai)
    {
        return view('admin.pegawai.edit', compact('pegawai'));
    }

    // Memperbarui data pegawai
    public function update(Request $request, Pegawai $pegawai)
    {
        $validated = $request->validate([
            'nip' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('pegawais', 'nip')
                    ->ignore($pegawai->id_pegawai, 'id_pegawai'),
            ],
            'nama' => [
                'required',
                'string',
                'max:150',
            ],
            'jabatan' => [
                'nullable',
                'string',
                'max:100',
            ],
            'unit_kerja' => [
                'nullable',
                'string',
                'max:100',
            ],
            'status_pegawai' => [
                'required',
                'string',
                'max:20',
            ],
        ]);

        $pegawai->update($validated);

        return redirect()
            ->route('admin.pegawai.show', $pegawai->id_pegawai)
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    // Menghapus data pegawai

    public function destroy(Pegawai $pegawai)
    {
        if (
            $pegawai->pengajuanWfhs()->exists() ||
            $pegawai->pelaksanaanWfhs()->exists()
        ) {
            return redirect()
                ->route('admin.pegawai.index')
                ->with(
                    'error',
                    'Pegawai tidak dapat dihapus karena sudah memiliki riwayat WFH. Silakan ubah status pegawai menjadi Tidak Aktif.'
                );
        }

        $pegawai->delete();

        return redirect()
            ->route('admin.pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }
}
