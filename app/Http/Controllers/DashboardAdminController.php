<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\PengajuanWfh;
use App\Models\PelaksanaanWfh;

class DashboardAdminController extends Controller
{
    public function index()
    {
        // Ringkasan jumlah pegawai
        $totalPegawai = Pegawai::count();

        // Ringkasan pengajuan WFH
        $totalPengajuan = PengajuanWfh::count();

        $pengajuanMenunggu = PengajuanWfh::where('status', 'Menunggu')->count();

        $pengajuanDisetujui = PengajuanWfh::where('status', 'Disetujui')->count();

        $pengajuanDitolak = PengajuanWfh::where('status', 'Ditolak')->count();

        // Ringkasan pelaksanaan WFH
        $pelaksanaanTerjadwal = PelaksanaanWfh::where(
            'status_pelaksanaan',
            'Terjadwal'
        )->count();

        $pelaksanaanTerlaksana = PelaksanaanWfh::where(
            'status_pelaksanaan',
            'Terlaksana'
        )->count();

        $pelaksanaanTidakTerlaksana = PelaksanaanWfh::where(
            'status_pelaksanaan',
            'Tidak Terlaksana'
        )->count();

        // Lima pengajuan WFH terbaru
        $pengajuanTerbaru = PengajuanWfh::with('pegawai')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPegawai',
            'totalPengajuan',
            'pengajuanMenunggu',
            'pengajuanDisetujui',
            'pengajuanDitolak',
            'pelaksanaanTerjadwal',
            'pelaksanaanTerlaksana',
            'pelaksanaanTidakTerlaksana',
            'pengajuanTerbaru'
        ));
    }
}
