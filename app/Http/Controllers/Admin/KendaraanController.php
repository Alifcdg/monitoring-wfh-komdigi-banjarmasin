<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kendaraan::withCount('pegawais');

        // Pencarian kendaraan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_kendaraan', 'like', "%{$search}%")
                    ->orWhere('jenis_kendaraan', 'like', "%{$search}%")
                    ->orWhere('jenis_bbm', 'like', "%{$search}%");
            });
        }

        // Filter jenis kendaraan
        if ($request->filled('jenis_kendaraan')) {
            $query->where('jenis_kendaraan', $request->jenis_kendaraan);
        }

        // Daftar kendaraan
        $kendaraans = $query
            ->orderBy('nama_kendaraan')
            ->paginate(10)
            ->withQueryString();

        // Ringkasan
        $totalKendaraan = Kendaraan::count();
        $totalPegawaiMenggunakanKendaraan = Kendaraan::has('pegawais')
            ->withCount('pegawais')
            ->get()
            ->sum('pegawais_count');

        return view('admin.kendaraan.index', compact(
            'kendaraans',
            'totalKendaraan',
            'totalPegawaiMenggunakanKendaraan'
        ));
    }
    public function create()
{
    return view('admin.kendaraan.create');
}

    public function store(Request $request)
    {
        $validated = $request->validate([
        'nama_kendaraan' => [
            'required',
            'string',
            'max:100',
            Rule::unique('kendaraans', 'nama_kendaraan'),
        ],
        'jenis_kendaraan' => 'required|string|max:30',
        'jenis_bbm' => 'nullable|string|max:30',
        'efisiensi_km_per_liter' => 'nullable|numeric|min:0.01|max:9999.99',
        'sumber_efisiensi' => 'nullable|string|max:255',
    ], [
        'nama_kendaraan.required' => 'Nama kendaraan wajib diisi.',
        'nama_kendaraan.unique' => 'Nama kendaraan tersebut sudah terdaftar.',
        'jenis_kendaraan.required' => 'Jenis kendaraan wajib dipilih.',
        'efisiensi_km_per_liter.numeric' => 'Efisiensi kendaraan harus berupa angka.',
        'efisiensi_km_per_liter.min' => 'Efisiensi kendaraan harus lebih dari 0.',
    ]);

        Kendaraan::create($validated);

        return redirect()
            ->route('admin.kendaraan.index')
            ->with('success', 'Data kendaraan berhasil ditambahkan.');
}

    public function show(Kendaraan $kendaraan)
    {
        $kendaraan->load('pegawais');

        return view('admin.kendaraan.show', compact('kendaraan'));
}

    public function edit(Kendaraan $kendaraan)
    {
        return view('admin.kendaraan.edit', compact('kendaraan'));
}

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $validated = $request->validate([
            'nama_kendaraan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kendaraans', 'nama_kendaraan')
                    ->ignore($kendaraan->id_kendaraan, 'id_kendaraan'),
            ],
            'jenis_kendaraan' => 'required|string|max:30',
            'jenis_bbm' => 'nullable|string|max:30',
            'efisiensi_km_per_liter' => 'nullable|numeric|min:0.01|max:9999.99',
            'sumber_efisiensi' => 'nullable|string|max:255',
        ], [
            'nama_kendaraan.required' => 'Nama kendaraan wajib diisi.',
            'nama_kendaraan.unique' => 'Nama kendaraan tersebut sudah digunakan.',
            'jenis_kendaraan.required' => 'Jenis kendaraan wajib dipilih.',
            'efisiensi_km_per_liter.numeric' => 'Efisiensi kendaraan harus berupa angka.',
            'efisiensi_km_per_liter.min' => 'Efisiensi kendaraan harus lebih dari 0.',
        ]);

        $kendaraan->update($validated);

        return redirect()
            ->route('admin.kendaraan.show', $kendaraan->id_kendaraan)
            ->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        // Periksa apakah kendaraan masih digunakan pegawai
        if ($kendaraan->pegawais()->exists()) {
            return redirect()
                ->route('admin.kendaraan.show', $kendaraan->id_kendaraan)
                ->with('error', 'Kendaraan tidak dapat dihapus karena masih digunakan oleh pegawai.');
        }

        $kendaraan->delete();

        return redirect()
            ->route('admin.kendaraan.index')
            ->with('success', 'Data kendaraan berhasil dihapus.');
}
}
