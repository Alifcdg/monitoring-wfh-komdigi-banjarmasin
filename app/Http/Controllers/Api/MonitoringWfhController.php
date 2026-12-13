<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MonitoringWfhService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MonitoringWfhController extends Controller
{
    protected MonitoringWfhService $monitoringService;

    public function __construct(
        MonitoringWfhService $monitoringService
    ) {
        $this->monitoringService = $monitoringService;
    }

    public function ringkasan(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        $tanggalMulai = $validated['tanggal_mulai']
            ?? Carbon::now()->startOfMonth()->toDateString();

        $tanggalSelesai = $validated['tanggal_selesai']
            ?? Carbon::now()->toDateString();

        $user = $request->user();
        $namaRole = $user?->role?->nama_role;

        $pegawaiId = null;

        if ($user && $namaRole === 'Pegawai') {
            if (!$user->pegawai_id) {
                return response()->json([
                    'message' => 'Akun belum terhubung dengan data pegawai.',
                ], 403);
            }

            $pegawaiId = $user->pegawai_id;
        } elseif (
            $user &&
            !in_array($namaRole, ['Admin', 'Kepala Balai'])
        ) {
            return response()->json([
                'message' => 'Anda tidak memiliki hak akses.',
            ], 403);
        }

        $dataWfh = $this->monitoringService->ambilDataWfh(
            $tanggalMulai,
            $tanggalSelesai,
            $pegawaiId
        );

        $hasil = $this->monitoringService->hitungRingkasan(
            $dataWfh
        );

        $tren = $this->monitoringService->hitungTrenEfisiensi(
            $dataWfh
        );

        return response()->json([
            'message' => 'Ringkasan monitoring WFH berhasil diambil.',
            'periode' => [
                'tanggal_mulai' => $tanggalMulai,
                'tanggal_selesai' => $tanggalSelesai,
            ],
            'data' => $hasil,
            'tren' => $tren,
        ]);
    }
}
