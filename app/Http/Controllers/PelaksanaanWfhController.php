<?php

namespace App\Http\Controllers;

use App\Services\PelaksanaanWfhService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PelaksanaanWfhController extends Controller
{
    protected PelaksanaanWfhService $pelaksanaanService;

    public function __construct(PelaksanaanWfhService $pelaksanaanService)
    {
        $this->pelaksanaanService = $pelaksanaanService;
    }

    /**
     * Menampilkan daftar pelaksanaan WFH milik pegawai.
     */

    public function index(Request $request)
    {
        $pegawai = $request->user()->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        // Validasi filter
        $validated = $request->validate([
            'status' => [
                'nullable',
                'in:Terjadwal,Terlaksana,Tidak Terlaksana',
            ],
            'tanggal_dari' => [
                'nullable',
                'date',
            ],
            'tanggal_sampai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_dari',
            ],
        ]);

        // Query jadwal pelaksanaan WFH milik pegawai
        $query = $pegawai->pelaksanaanWfhs();

        // Filter berdasarkan status
        if (!empty($validated['status'])) {
            $query->where(
                'status_pelaksanaan',
                $validated['status']
            );
        }

        // Filter tanggal awal
        if (!empty($validated['tanggal_dari'])) {
            $query->whereDate(
                'tanggal_wfh',
                '>=',
                $validated['tanggal_dari']
            );
        }

        // Filter tanggal akhir
        if (!empty($validated['tanggal_sampai'])) {
            $query->whereDate(
                'tanggal_wfh',
                '<=',
                $validated['tanggal_sampai']
            );
        }

        // Urutkan dari tanggal terbaru
        $pelaksanaans = $query
            ->orderByDesc('tanggal_wfh')
            ->paginate(10)
            ->withQueryString();

        return view('pelaksanaan-wfh.index', compact(
            'pegawai',
            'pelaksanaans'
        ));
    }

    /**
     * Mengonfirmasi pelaksanaan WFH oleh pegawai.
     */

    public function konfirmasi(Request $request, int $id)
    {
        $user = $request->user();
        $pegawai = $user->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        try {
            $this->pelaksanaanService->konfirmasi(
                $id,
                $pegawai,
                $user
            );
        } catch (ValidationException $e) {
            return redirect()
                ->route('pegawai.pelaksanaan-wfh.index')
                ->withErrors($e->errors());
        }

        return redirect()
            ->route('pegawai.pelaksanaan-wfh.index')
            ->with('success', 'Konfirmasi pelaksanaan WFH berhasil disimpan.');
    }
}
