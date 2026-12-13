<?php

namespace App\Http\Controllers\KepalaBalai;

use App\Http\Controllers\Controller;
use App\Models\Pegawai;
use App\Services\MonitoringWfhService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Request;

class DashboardKepalaBalaiController extends Controller
{
    public function __construct(
        protected MonitoringWfhService $monitoringService
    ) {}

    public function index(Request $request)
    {
        $request->validate([
            'periode' => ['nullable', 'in:minggu,bulan,tahun,kustom'],
            'tanggal_mulai' => [
                'required_if:periode,kustom',
                'nullable',
                'date',
                'before_or_equal:today',
            ],
            'tanggal_selesai' => [
                'required_if:periode,kustom',
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
                'before_or_equal:today',
            ],
        ]);

        $periode = $request->query('periode', 'bulan');

        $hariIni = now()->startOfDay();

        // Menentukan rentang tanggal berdasarkan filter.
        switch ($periode) {
            case 'minggu':
                $awal = $hariIni->copy()->startOfWeek(Carbon::MONDAY);
                $akhir = $hariIni->copy();

                break;

            case 'tahun':
                $awal = $hariIni->copy()->startOfYear();
                $akhir = $hariIni->copy();

                break;

            case 'kustom':
                $awal = Carbon::parse($request->tanggal_mulai)->startOfDay();
                $akhir = Carbon::parse($request->tanggal_selesai)->startOfDay();

                break;

            case 'bulan':
            default:
                $periode = 'bulan';
                $awal = $hariIni->copy()->startOfMonth();
                $akhir = $hariIni->copy();

                break;
        }

        $tanggalMulai = $awal->toDateString();
        $tanggalSelesai = $akhir->toDateString();

        // Mengambil data WFH sesuai periode terpilih.
        $dataWfh = $this->monitoringService->ambilDataWfh(
            $tanggalMulai,
            $tanggalSelesai
        );

        // Menghitung ringkasan efisiensi.
        $ringkasan = $this->monitoringService->hitungRingkasan(
            $dataWfh
        );

        // Grafik mingguan untuk periode bulanan,
        // grafik harian untuk periode mingguan.
        $trenMingguan = collect();

        if (in_array($periode, ['bulan', 'minggu'])) {
            $jenisTren = $periode === 'minggu'
                ? 'harian'
                : 'mingguan';

            $trenMingguan = $this->monitoringService
                ->hitungTrenEfisiensi($dataWfh, $jenisTren);
        }

        // Mengelompokkan data berdasarkan bulan.
        $trenBulanan = $dataWfh
            ->groupBy(function ($item) {
                return Carbon::parse($item->tanggal_wfh)->format('Y-m');
            })
            ->map(function ($data, $periodeBulan) {
                $hasil = $this->monitoringService->hitungRingkasan(
                    new EloquentCollection($data->all())
                );

                return [
                    'periode' => $periodeBulan,
                    'label' => Carbon::createFromFormat('Y-m', $periodeBulan)
                        ->translatedFormat('M Y'),
                    'jumlah_hari_wfh' => $hasil['total_hari_wfh'],
                    'bbm_liter' => $hasil['total_penghematan_bbm_liter'],
                    'emisi_kg' => $hasil['total_pengurangan_emisi_kg'],
                    'air_liter' => $hasil['total_penghematan_air_liter'],
                    'listrik_kwh' => $hasil['total_penghematan_listrik_kwh'],
                ];
            })
            ->values();

        $totalPegawai = Pegawai::count();

        return view('kepala-balai.dashboard', compact(
            'ringkasan',
            'trenMingguan',
            'trenBulanan',
            'totalPegawai',
            'tanggalMulai',
            'tanggalSelesai',
            'periode'
        ));
    }
}
