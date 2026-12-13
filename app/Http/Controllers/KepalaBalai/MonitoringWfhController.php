<?php

namespace App\Http\Controllers\KepalaBalai;

use App\Http\Controllers\Controller;
use App\Models\PelaksanaanWfh;
use Illuminate\Http\Request;

class MonitoringWfhController extends Controller
{
    /**
     * Menampilkan daftar monitoring pelaksanaan WFH.
     */
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => [
                'nullable',
                'date',
            ],
            'tanggal_selesai' => [
                'nullable',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'search' => [
                'nullable',
                'string',
                'max:100',
            ],
            'status' => [
                'nullable',
                'string',
                'max:50',
            ],
        ]);

        $tanggalMulai = $request->query('tanggal_mulai');
        $tanggalSelesai = $request->query('tanggal_selesai');
        $search = $request->query('search');
        $status = $request->query('status');

        // Query berdasarkan periode tanggal
        $queryPeriode = PelaksanaanWfh::query()
            ->when($tanggalMulai, function ($query) use ($tanggalMulai) {
                $query->whereDate('tanggal_wfh', '>=', $tanggalMulai);
            })
            ->when($tanggalSelesai, function ($query) use ($tanggalSelesai) {
                $query->whereDate('tanggal_wfh', '<=', $tanggalSelesai);
            });

        // Ringkasan seluruh data berdasarkan periode
        $totalData = (clone $queryPeriode)->count();

        $totalTerlaksana = (clone $queryPeriode)
            ->where('status_pelaksanaan', 'Terlaksana')
            ->count();

        $totalStatusLainnya = (clone $queryPeriode)
            ->where(function ($query) {
                $query->where('status_pelaksanaan', '!=', 'Terlaksana')
                    ->orWhereNull('status_pelaksanaan');
            })
            ->count();

        // Query khusus tabel
        $queryTabel = clone $queryPeriode;

        // Pencarian nama atau NIP pegawai
        if ($search) {
            $queryTabel->whereHas('pegawai', function ($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        // Filter status pelaksanaan
        if ($status) {
            $queryTabel->where('status_pelaksanaan', $status);
        }

        // Ambil data pelaksanaan WFH
        $pelaksanaanWfh = $queryTabel
            ->with('pegawai')
            ->orderByDesc('tanggal_wfh')
            ->orderByDesc('id_pelaksanaan')
            ->paginate(10)
            ->withQueryString();

        return view('kepala-balai.monitoring-wfh.index', compact(
            'pelaksanaanWfh',
            'totalData',
            'totalTerlaksana',
            'totalStatusLainnya',
            'tanggalMulai',
            'tanggalSelesai',
            'search',
            'status'
        ));
    }

    /**
     * Menampilkan detail pelaksanaan WFH.
     */
    public function show($id)
    {
        $pelaksanaanWfh = PelaksanaanWfh::with([
            'pegawai',
            'dikonfirmasiOleh',
        ])->findOrFail($id);

        return view('kepala-balai.monitoring-wfh.show', compact(
            'pelaksanaanWfh'
        ));
    }
}
