<?php

namespace App\Http\Controllers;

use App\Services\MonitoringWfhService;
use Illuminate\Http\Request;

class DashboardPegawaiController extends Controller
{
    protected MonitoringWfhService $monitoringService;

    public function __construct(MonitoringWfhService $monitoringService)
    {
        $this->monitoringService = $monitoringService;
    }

    public function index(Request $request)
    {
        $user = $request->user();

        // Mengambil data pegawai dari akun yang sedang login.
        $pegawai = $user->pegawai;

        // Memastikan akun memiliki data pegawai.
        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        // Mengambil seluruh jadwal WFH, termasuk jadwal mendatang.
        $pelaksanaanWfhs = $this->monitoringService->ambilDataWfh(
            '2000-01-01',
            '9999-12-31',
            $pegawai->id_pegawai
        );

        // Menghitung ringkasan berdasarkan snapshot.
        $ringkasan = $this->monitoringService->hitungRingkasan(
            $pelaksanaanWfhs
        );

        // Mengambil lima aktivitas WFH terbaru.
        $aktivitasWfh = $pelaksanaanWfhs
            ->sortByDesc('tanggal_wfh')
            ->take(5)
            ->values();

        return view('dashboard.pegawai', compact(
            'pegawai',
            'ringkasan',
            'aktivitasWfh'
        ));
    }
}
