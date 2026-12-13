<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanWfh;
use App\Models\VerifikasiWfh;
use App\Models\PelaksanaanWfh;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PengajuanWfhController extends Controller
{
    public function index(Request $request)
    {
        $query = PengajuanWfh::with('pegawai');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('pegawai', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengajuan = $query->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $totalPengajuan = PengajuanWfh::count();
        $pengajuanMenunggu = PengajuanWfh::where('status', 'Menunggu')->count();
        $pengajuanDisetujui = PengajuanWfh::where('status', 'Disetujui')->count();
        $pengajuanDitolak = PengajuanWfh::where('status', 'Ditolak')->count();

        return view('admin.pengajuan-wfh.index', compact(
            'pengajuan',
            'totalPengajuan',
            'pengajuanMenunggu',
            'pengajuanDisetujui',
            'pengajuanDitolak'
        ));
    }

    public function show($id)
    {
        $pengajuan = PengajuanWfh::with([
            'pegawai.kendaraan',
            'verifikasiWfhs.user'
        ])->findOrFail($id);

        return view('admin.pengajuan-wfh.show', compact('pengajuan'));
    }

    public function verifikasi(Request $request, $id)
    {
        $validated = $request->validate([
            'status_verifikasi' => 'required|in:Disetujui,Ditolak',
            'catatan' => 'nullable|string|max:1000',
        ]);

        try {
            DB::transaction(function () use ($validated, $id, $request) {
                $pengajuan = PengajuanWfh::where('id_pengajuan', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pengajuan->status !== 'Menunggu') {
                    throw new \Exception(
                        'Pengajuan ini sudah diverifikasi sebelumnya.'
                    );
                }

                VerifikasiWfh::create([
                    'pengajuan_wfh_id' => $pengajuan->id_pengajuan,
                    'user_id' => $request->user()->id_user,
                    'status_verifikasi' => $validated['status_verifikasi'],
                    'catatan' => $validated['catatan'] ?? null,
                    'tanggal_verifikasi' => now(),
                ]);

                $pengajuan->update([
                    'status' => $validated['status_verifikasi'],
                ]);

                // Membuat jadwal pelaksanaan jika pengajuan disetujui.
                if ($validated['status_verifikasi'] === 'Disetujui') {
                    $tanggalMulai = Carbon::parse($pengajuan->tanggal_mulai);
                    $tanggalSelesai = Carbon::parse($pengajuan->tanggal_selesai);

                    for (
                        $tanggal = $tanggalMulai->copy();
                        $tanggal->lte($tanggalSelesai);
                        $tanggal->addDay()
                    ) {
                        // Jumat sudah dijadwalkan secara otomatis.
                        if ($tanggal->isFriday()) {
                            continue;
                        }

                        // Mencegah jadwal pelaksanaan ganda.
                        PelaksanaanWfh::firstOrCreate(
                            [
                                'pegawai_id' => $pengajuan->pegawai_id,
                                'tanggal_wfh' => $tanggal->toDateString(),
                            ],
                            [
                                'sumber_jadwal' => 'Pengajuan',
                                'status_pelaksanaan' => 'Terjadwal',
                            ]
                        );
                    }
                }
            });

            return redirect()
                ->route('admin.pengajuan-wfh.show', $id)
                ->with('success', 'Pengajuan WFH berhasil diverifikasi.');

        } catch (\Exception $e) {
            return redirect()
                ->route('admin.pengajuan-wfh.show', $id)
                ->with('error', $e->getMessage());
        }
    }
}
