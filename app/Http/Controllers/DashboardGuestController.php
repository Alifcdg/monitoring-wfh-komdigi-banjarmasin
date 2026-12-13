<?php

namespace App\Http\Controllers;

use App\Services\MonitoringWfhService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardGuestController extends Controller
{
    protected MonitoringWfhService $monitoringService;

    public function __construct(MonitoringWfhService $monitoringService)
    {
        $this->monitoringService = $monitoringService;
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'periode' => ['nullable', 'in:mingguan,bulanan'],
            'tanggal_minggu' => ['nullable', 'date_format:Y-m-d'],
            'bulan' => ['nullable', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
        ]);

        $hariIni = Carbon::today();

        $periode = $validated['periode'] ?? 'mingguan';

        if ($periode === 'bulanan') {
            $bulanTerpilih = $validated['bulan']
                ?? $hariIni->format('Y-m');

            $tanggalDipilih = Carbon::createFromFormat(
                '!Y-m',
                $bulanTerpilih
            );

            $tanggalMulai = $tanggalDipilih->copy()
                ->startOfMonth()
                ->toDateString();

            $tanggalSelesai = $tanggalDipilih->copy()
                ->endOfMonth()
                ->toDateString();

            $periodeLabel = $tanggalDipilih->translatedFormat('F Y');

            $tanggalMinggu = $validated['tanggal_minggu']
                ?? $hariIni->toDateString();
        } else {
            $tanggalMinggu = $validated['tanggal_minggu']
                ?? $hariIni->toDateString();

            $tanggalDipilih = Carbon::createFromFormat(
                '!Y-m-d',
                $tanggalMinggu
            );

            $awalMinggu = $tanggalDipilih->copy()
                ->startOfWeek(Carbon::MONDAY);

            $akhirMinggu = $tanggalDipilih->copy()
                ->endOfWeek(Carbon::SUNDAY);

            $tanggalMulai = $awalMinggu->toDateString();
            $tanggalSelesai = $akhirMinggu->toDateString();

            $periodeLabel =
                $awalMinggu->format('d/m/Y') .
                ' - ' .
                $akhirMinggu->format('d/m/Y');

            $bulanTerpilih = $hariIni->format('Y-m');
        }

        $dataWfh = $this->monitoringService->ambilDataWfh(
            $tanggalMulai,
            $tanggalSelesai
        );

        $ringkasan = $this->monitoringService->hitungRingkasan(
            $dataWfh
        );

        $trenEfisiensi = $this->monitoringService->hitungTrenEfisiensi(
            $dataWfh,
            $periode
        );

        return view('dashboard.guest', compact(
            'ringkasan',
            'trenEfisiensi',
            'periodeLabel',
            'periode',
            'tanggalMinggu',
            'bulanTerpilih'
        ));
    }
}
