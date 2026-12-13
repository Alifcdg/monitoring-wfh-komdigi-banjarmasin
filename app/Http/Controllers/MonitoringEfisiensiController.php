<?php

namespace App\Http\Controllers;

use App\Services\MonitoringWfhService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MonitoringEfisiensiController extends Controller
{
    protected MonitoringWfhService $monitoringService;

    public function __construct(MonitoringWfhService $monitoringService)
    {
        $this->monitoringService = $monitoringService;
    }

    public function index(Request $request)
    {
        $user = $request->user();
        $pegawai = $user->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        $tanggalMulai = $request->input(
            'tanggal_mulai',
            Carbon::now()->startOfMonth()->format('Y-m-d')
        );

        $tanggalSelesai = $request->input(
            'tanggal_selesai',
            Carbon::today()->format('Y-m-d')
        );

        // Validasi rentang tanggal
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        $dataWfh = $this->monitoringService->ambilDataWfh(
            $tanggalMulai,
            $tanggalSelesai,
            $pegawai->id_pegawai
        );

        $ringkasan = $this->monitoringService->hitungRingkasan($dataWfh);

        $trenHarian = $this->monitoringService->hitungTrenEfisiensi(
            $dataWfh,
            'harian'
        );

        $trenMingguan = $this->monitoringService->hitungTrenEfisiensi(
            $dataWfh,
            'mingguan'
        );

        return view('monitoring-efisiensi.index', compact(
            'pegawai',
            'tanggalMulai',
            'tanggalSelesai',
            'ringkasan',
            'trenHarian',
            'trenMingguan'
        ));
    }
}
