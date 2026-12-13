<?php

namespace App\Http\Controllers;

use App\Models\PengajuanWfh;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PengajuanWfhController extends Controller
{
    /**
     * Menampilkan daftar pengajuan WFH milik pegawai.
     */

/**
 * Menampilkan riwayat pengajuan dan pelaksanaan WFH milik pegawai.
 */

    public function index(Request $request)
    {
    $pegawai = $request->user()->pegawai;

    if (!$pegawai) {
        abort(404, 'Data pegawai tidak ditemukan.');
    }

    // Validasi filter
    $request->validate([
        'status' => 'nullable|in:Menunggu,Disetujui,Ditolak',
        'tanggal_dari' => 'nullable|date',
        'tanggal_sampai' => 'nullable|date|after_or_equal:tanggal_dari',
    ]);

    // Query riwayat pengajuan milik pegawai
    $query = $pegawai->pengajuanWfhs();

    // Filter berdasarkan status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    // Filter berdasarkan tanggal pengajuan dibuat
    if ($request->filled('tanggal_dari')) {
        $query->whereDate('created_at', '>=', $request->tanggal_dari);
    }

    if ($request->filled('tanggal_sampai')) {
        $query->whereDate('created_at', '<=', $request->tanggal_sampai);
    }

    // Pagination 10 data per halaman
    $pengajuans = $query
        ->latest('created_at')
        ->paginate(10)
        ->withQueryString();

    $pelaksanaans = $pegawai->pelaksanaanWfhs()
        ->orderByDesc('tanggal_wfh')
        ->get();

    return view('pengajuan-wfh.index', compact(
        'pegawai',
        'pengajuans',
        'pelaksanaans'
    ));
    }

    /**
     * Menampilkan formulir pengajuan WFH.
     */
    public function create(Request $request)
    {
        $pegawai = $request->user()->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        return view('pengajuan-wfh.create', compact('pegawai'));
    }

    /**
     * Menyimpan pengajuan WFH baru.
     */
    public function store(Request $request)
    {
        $pegawai = $request->user()->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        $validated = $this->validasiPengajuan($request);

        $tanggalWfh = $this->ambilTanggalWfh(
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai']
        );

        if (empty($tanggalWfh)) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal_mulai' => 'Pengajuan WFH tidak diperlukan karena seluruh tanggal yang dipilih merupakan jadwal WFH otomatis hari Jumat.',
                ]);
        }

        if ($this->periksaBentrok($pegawai->id_pegawai, $tanggalWfh)) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal_mulai' => 'Periode WFH bertabrakan dengan pengajuan sebelumnya yang masih Menunggu atau sudah Disetujui.',
                ]);
        }

        $pegawai->pengajuanWfhs()->create([
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'keterangan' => $validated['keterangan'] ?? null,
            'status' => 'Menunggu',
        ]);

        return redirect()
            ->route('pegawai.pengajuan-wfh.index')
            ->with('success', 'Pengajuan WFH berhasil dikirim dan menunggu verifikasi Admin.');
    }

    /**
     * Menampilkan formulir edit pengajuan.
     */
    public function edit(Request $request, int $id)
    {
        $pegawai = $request->user()->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        $pengajuan = $pegawai->pengajuanWfhs()
            ->where('id_pengajuan', $id)
            ->firstOrFail();

        if ($pengajuan->status !== 'Menunggu') {
            return redirect()
                ->route('pegawai.pengajuan-wfh.index')
                ->with('error', 'Hanya pengajuan berstatus Menunggu yang dapat diedit.');
        }

        return view('pengajuan-wfh.edit', compact('pegawai', 'pengajuan'));
    }

    /**
     * Memperbarui pengajuan WFH.
     */
    public function update(Request $request, int $id)
    {
        $pegawai = $request->user()->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        $pengajuan = $pegawai->pengajuanWfhs()
            ->where('id_pengajuan', $id)
            ->firstOrFail();

        if ($pengajuan->status !== 'Menunggu') {
            return redirect()
                ->route('pegawai.pengajuan-wfh.index')
                ->with('error', 'Hanya pengajuan berstatus Menunggu yang dapat diedit.');
        }

        $validated = $this->validasiPengajuan($request);

        $tanggalWfh = $this->ambilTanggalWfh(
            $validated['tanggal_mulai'],
            $validated['tanggal_selesai']
        );

        if (empty($tanggalWfh)) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal_mulai' => 'Pengajuan WFH tidak diperlukan karena seluruh tanggal yang dipilih merupakan jadwal WFH otomatis hari Jumat.',
                ]);
        }

        if (
            $this->periksaBentrok(
                $pegawai->id_pegawai,
                $tanggalWfh,
                $pengajuan->id_pengajuan
            )
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'tanggal_mulai' => 'Periode WFH bertabrakan dengan pengajuan lain yang masih Menunggu atau sudah Disetujui.',
                ]);
        }

        $pengajuan->update([
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('pegawai.pengajuan-wfh.index')
            ->with('success', 'Pengajuan WFH berhasil diperbarui.');
    }

    /**
     * Menghapus pengajuan WFH.
     */
    public function destroy(Request $request, int $id)
    {
        $pegawai = $request->user()->pegawai;

        if (!$pegawai) {
            abort(404, 'Data pegawai tidak ditemukan.');
        }

        $pengajuan = $pegawai->pengajuanWfhs()
            ->where('id_pengajuan', $id)
            ->firstOrFail();

        if ($pengajuan->status !== 'Menunggu') {
            return redirect()
                ->route('pegawai.pengajuan-wfh.index')
                ->with('error', 'Hanya pengajuan berstatus Menunggu yang dapat dihapus.');
        }

        $pengajuan->delete();

        return redirect()
            ->route('pegawai.pengajuan-wfh.index')
            ->with('success', 'Pengajuan WFH berhasil dihapus.');
    }

    /**
     * Validasi data pengajuan.
     */
    private function validasiPengajuan(Request $request): array
    {
        return $request->validate([
            'tanggal_mulai' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ], [
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_mulai.after_or_equal' => 'Tanggal mulai tidak boleh sebelum hari ini.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',
        ]);
    }

    /**
     * Mengambil tanggal WFH selain hari Jumat.
     */
    private function ambilTanggalWfh(
        string $tanggalMulai,
        string $tanggalSelesai
    ): array {
        $tanggalWfh = [];

        $mulai = Carbon::parse($tanggalMulai);
        $selesai = Carbon::parse($tanggalSelesai);

        for (
            $tanggal = $mulai->copy();
            $tanggal->lte($selesai);
            $tanggal->addDay()
        ) {
            if (!$tanggal->isFriday()) {
                $tanggalWfh[] = $tanggal->toDateString();
            }
        }

        return $tanggalWfh;
    }

    /**
     * Memeriksa bentrok tanggal WFH.
     */
    private function periksaBentrok(
        int $pegawaiId,
        array $tanggalWfh,
        ?int $pengajuanDikecualikan = null
    ): bool {
        $query = PengajuanWfh::where('pegawai_id', $pegawaiId)
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->whereDate('tanggal_mulai', '<=', max($tanggalWfh))
            ->whereDate('tanggal_selesai', '>=', min($tanggalWfh));

        if ($pengajuanDikecualikan !== null) {
            $query->where('id_pengajuan', '!=', $pengajuanDikecualikan);
        }

        return $query->get()->contains(function ($pengajuan) use ($tanggalWfh) {
            $tanggalLama = Carbon::parse($pengajuan->tanggal_mulai);
            $tanggalAkhir = Carbon::parse($pengajuan->tanggal_selesai);

            while ($tanggalLama->lte($tanggalAkhir)) {
                if (
                    !$tanggalLama->isFriday() &&
                    in_array($tanggalLama->toDateString(), $tanggalWfh)
                ) {
                    return true;
                }

                $tanggalLama->addDay();
            }

            return false;
        });
    }
}
