<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PelaksanaanWfh;
use App\Services\PelaksanaanWfhService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PelaksanaanWfhController extends Controller
{
    protected PelaksanaanWfhService $pelaksanaanService;

    public function __construct(
        PelaksanaanWfhService $pelaksanaanService
    ) {
        $this->pelaksanaanService = $pelaksanaanService;
    }

    // Menampilkan seluruh data pelaksanaan WFH untuk Admin.
    public function indexAdmin()
    {
        $pelaksanaan = PelaksanaanWfh::with('pegawai')
            ->latest('tanggal_wfh')
            ->get();

        return response()->json([
            'message' => 'Seluruh data pelaksanaan WFH berhasil diambil.',
            'data' => $pelaksanaan,
        ], 200);
    }

    // Menampilkan data pelaksanaan WFH milik Pegawai.
    public function indexPegawai()
    {
        $pegawai = request()->user()?->pegawai;

        if (!$pegawai) {
            return response()->json([
                'message' => 'Data pegawai tidak ditemukan.',
            ], 404);
        }

        $pelaksanaan = PelaksanaanWfh::where(
            'pegawai_id',
            $pegawai->id_pegawai
        )
            ->latest('tanggal_wfh')
            ->get();

        return response()->json([
            'message' => 'Data pelaksanaan WFH berhasil diambil.',
            'data' => $pelaksanaan,
        ], 200);
    }

    // Konfirmasi realisasi WFH oleh Pegawai.
    public function konfirmasi(Request $request, int $id)
    {
        $validated = $request->validate([
            'status_pelaksanaan' => [
                'required',
                'in:Terlaksana,Tidak Terlaksana',
            ],
        ]);

        $user = $request->user();
        $pegawai = $user->pegawai;

        if (!$pegawai) {
            return response()->json([
                'message' => 'Data pegawai tidak ditemukan.',
            ], 404);
        }

        try {
            $hasil = $this->pelaksanaanService->konfirmasi(
                $id,
                $pegawai,
                $user,
                $validated['status_pelaksanaan']
            );
        } catch (ValidationException $e) {
            return response()->json([
                'message' => collect($e->errors())->flatten()->first(),
                'errors' => $e->errors(),
            ], 422);
        }

        return response()->json([
            'message' => 'Konfirmasi pelaksanaan WFH berhasil disimpan.',
            'data' => $hasil,
        ], 200);
    }
}
