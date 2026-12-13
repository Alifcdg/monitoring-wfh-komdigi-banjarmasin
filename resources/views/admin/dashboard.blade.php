@extends('layouts.app')

@section('content')
<div class="space-y-6">

    <!-- HEADER -->
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Dashboard Admin
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Ringkasan pengelolaan dan aktivitas Sistem Monitoring WFH.
        </p>
    </div>

    <!-- STATISTIK PEGAWAI -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <!-- TOTAL PEGAWAI -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Pegawai
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $totalPegawai }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="9" cy="8" r="4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2 21a7 7 0 0 1 14 0m1-13a4 4 0 0 1 0 8m1 1a6 6 0 0 1 4 5"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">
                Pegawai terdaftar dalam sistem
            </p>
        </div>

        <!-- TOTAL PENGAJUAN -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Total Pengajuan
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-slate-800">
                        {{ $totalPengajuan }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="4" y="3" width="16" height="18" rx="2"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 8h8M8 12h8M8 16h5"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">
                Seluruh pengajuan WFH
            </p>
        </div>

        <!-- MENUNGGU VERIFIKASI -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Menunggu Verifikasi
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-amber-600">
                        {{ $pengajuanMenunggu }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">
                Pengajuan yang perlu diperiksa
            </p>
        </div>

        <!-- DISETUJUI -->
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">
                        Pengajuan Disetujui
                    </p>
                    <h2 class="mt-2 text-3xl font-bold text-emerald-600">
                        {{ $pengajuanDisetujui }}
                    </h2>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 2.5 2.5L16 9"/>
                    </svg>
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">
                Pengajuan yang telah disetujui
            </p>
        </div>

    </div>


    <!-- RINGKASAN PENGAJUAN DAN PELAKSANAAN -->
    <div>
        <h2 class="text-lg font-bold text-slate-800">
            Ringkasan Pengajuan dan Pelaksanaan WFH
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Informasi status pengajuan dan pelaksanaan WFH seluruh pegawai.
        </p>

        <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <!-- PENGAJUAN DITOLAK -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Pengajuan Ditolak
                        </p>
                        <h3 class="mt-2 text-3xl font-bold text-rose-600">
                            {{ $pengajuanDitolak }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-rose-50 text-rose-600">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 9 6 6m0-6-6 6"/>
                        </svg>
                    </div>
                </div>
                <p class="mt-3 text-xs text-slate-400">
                    Pengajuan yang tidak disetujui
                </p>
            </div>

            <!-- TERJADWAL -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Terjadwal
                </p>
                <h3 class="mt-2 text-3xl font-bold text-blue-700">
                    {{ $pelaksanaanTerjadwal }}
                </h3>
                <p class="mt-3 text-xs text-slate-400">
                    WFH yang telah dijadwalkan
                </p>
            </div>

            <!-- TERLAKSANA -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Terlaksana
                </p>
                <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                    {{ $pelaksanaanTerlaksana }}
                </h3>
                <p class="mt-3 text-xs text-slate-400">
                    WFH yang telah dikonfirmasi terlaksana
                </p>
            </div>

            <!-- TIDAK TERLAKSANA -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Tidak Terlaksana
                </p>
                <h3 class="mt-2 text-3xl font-bold text-rose-600">
                    {{ $pelaksanaanTidakTerlaksana }}
                </h3>
                <p class="mt-3 text-xs text-slate-400">
                    WFH yang tidak terlaksana
                </p>
            </div>

        </div>
    </div>

    <!-- PENGAJUAN TERBARU -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-4">
            <h2 class="text-lg font-bold text-slate-800">
                Pengajuan WFH Terbaru
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Lima pengajuan WFH yang terakhir dibuat.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Pegawai</th>
                        <th class="px-5 py-3 font-semibold">Tanggal Mulai</th>
                        <th class="px-5 py-3 font-semibold">Tanggal Selesai</th>
                        <th class="px-5 py-3 font-semibold">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse ($pengajuanTerbaru as $pengajuan)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-4 font-medium text-slate-800">
                                {{ $pengajuan->pegawai->nama ?? 'Pegawai tidak ditemukan' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $pengajuan->tanggal_mulai?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-slate-600">
                                {{ $pengajuan->tanggal_selesai?->format('d/m/Y') ?? '—' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($pengajuan->status === 'Menunggu')
                                    <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Menunggu
                                    </span>
                                @elseif ($pengajuan->status === 'Disetujui')
                                    <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Disetujui
                                    </span>
                                @elseif ($pengajuan->status === 'Ditolak')
                                    <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                        {{ $pengajuan->status }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-slate-400">
                                Belum ada pengajuan WFH.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection
