@extends('layouts.app')

@section('title', 'Dashboard Pegawai')

@section('description', 'Dashboard monitoring WFH untuk pegawai BLSDM Komdigi Banjarmasin.')

@section('content')

    @php
        $formatAngka = function ($nilai, $desimal = 2) {
            return $nilai === null
                ? '—'
                : number_format((float) $nilai, $desimal, ',', '.');
        };

        $formatRupiah = function ($nilai) {
            return $nilai === null
                ? '—'
                : 'Rp ' . number_format((float) $nilai, 0, ',', '.');
        };

        $nilaiTersedia = function ($ringkasan, $jumlahData, $key) {
            return ($ringkasan[$jumlahData] ?? 0) > 0
                ? ($ringkasan[$key] ?? null)
                : null;
        };

        $totalJadwalWfh = $ringkasan['total_jadwal_wfh'] ?? 0;
        $totalWfhTerlaksana = $ringkasan['total_hari_wfh'] ?? 0;

        $totalPenghematanBbm = $nilaiTersedia(
            $ringkasan,
            'jumlah_data_bbm_valid',
            'total_penghematan_bbm_liter'
        );

        $totalPenguranganEmisi = $nilaiTersedia(
            $ringkasan,
            'jumlah_data_emisi_valid',
            'total_pengurangan_emisi_kg'
        );

        $totalPenghematanAir = $nilaiTersedia(
            $ringkasan,
            'jumlah_data_air_valid',
            'total_penghematan_air_liter'
        );

        $totalPenghematanListrik = $nilaiTersedia(
            $ringkasan,
            'jumlah_data_listrik_valid',
            'total_penghematan_listrik_kwh'
        );

        $totalPenghematanBiaya = ($ringkasan['jumlah_biaya_tidak_lengkap'] ?? 0) === 0
            ? ($ringkasan['total_penghematan_biaya_rupiah'] ?? null)
            : null;
    @endphp

    <!-- CONTENT WRAPPER -->
<div class="space-y-8">

    <!-- PAGE HEADING -->
    <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-blue-700">
                Dashboard Pegawai
            </p>

            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                Selamat Datang, {{ $pegawai->nama }}!
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Berikut ringkasan aktivitas dan efisiensi WFH Anda.
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-xs text-slate-500">Tanggal Hari Ini</p>
            <p class="mt-1 text-sm font-semibold text-slate-800">
                {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
            </p>
        </div>
    </section>


    <!-- SUMMARY CARDS -->
    <section>
        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Ringkasan WFH
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi keseluruhan pelaksanaan WFH Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            <!-- TOTAL JADWAL -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="17" rx="2"/>
                            <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                        </svg>
                    </div>

                    <span class="text-xs font-medium text-slate-400">
                        Keseluruhan
                    </span>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">
                    Total Jadwal WFH
                </p>

                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ number_format($totalJadwalWfh, 0, ',', '.') }}
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Seluruh jadwal WFH tercatat
                </p>
            </div>


            <!-- WFH TERLAKSANA -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m8 12 2.5 2.5L16 9"/>
                        </svg>
                    </div>

                    <span class="text-xs font-medium text-emerald-600">
                        Terlaksana
                    </span>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">
                    WFH Terlaksana
                </p>

                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ number_format($totalWfhTerlaksana, 0, ',', '.') }}
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Jadwal dengan status terlaksana
                </p>
            </div>


            <!-- PENGHEMATAN BBM -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M3 21h14M8 7h4v5H8zM16 8h2l2 3v6a2 2 0 0 1-4 0v-4"/>
                        </svg>
                    </div>

                    <span class="text-xs font-medium text-amber-600">
                        Estimasi
                    </span>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">
                    Penghematan BBM
                </p>

                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ $formatAngka($totalPenghematanBbm) }}
                    <span class="text-sm font-semibold text-slate-500">Liter</span>
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Estimasi BBM yang dihemat
                </p>
            </div>


            <!-- PENGURANGAN EMISI -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 22c4-2 7-5.5 7-11a7 7 0 0 0-14 0c0 5.5 3 9 7 11z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 18c0-4 1-7 4-10M12 14c-1-2-2-3-4-4"/>
                        </svg>
                    </div>

                    <span class="text-xs font-medium text-teal-600">
                        Estimasi
                    </span>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">
                    Pengurangan Emisi CO₂
                </p>

                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ $formatAngka($totalPenguranganEmisi) }}
                    <span class="text-sm font-semibold text-slate-500">kg</span>
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Berdasarkan estimasi penghematan BBM
                </p>
            </div>

        </div>
    </section>


    <!-- ADDITIONAL EFFICIENCY -->
    <section>
        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Efisiensi Penggunaan Sumber Daya
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Estimasi penghematan air, listrik, dan biaya selama WFH.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            <!-- AIR -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Penghematan Air
                </p>

                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ $formatAngka($totalPenghematanAir) }}
                    <span class="text-sm font-semibold text-slate-500">Liter</span>
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Berdasarkan estimasi penggunaan air
                </p>
            </div>

            <!-- LISTRIK -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Penghematan Listrik
                </p>

                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ $formatAngka($totalPenghematanListrik) }}
                    <span class="text-sm font-semibold text-slate-500">kWh</span>
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Berdasarkan estimasi penggunaan listrik
                </p>
            </div>

            <!-- BIAYA -->
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">
                    Total Estimasi Penghematan Biaya
                </p>

                <p class="mt-2 text-2xl font-bold text-slate-900">
                    {{ $formatRupiah($totalPenghematanBiaya) }}
                </p>

                <p class="mt-2 text-xs text-slate-400">
                    Berdasarkan snapshot jumlah dan tarif yang tersedia
                </p>
            </div>

        </div>
    </section>


    <!-- INFORMATION SECTION -->
    <section>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                    </svg>
                </div>

                <div>
                    <h2 class="font-bold text-slate-800">
                        Informasi Aktivitas WFH
                    </h2>

                    <p class="text-xs text-slate-500">
                        Lima aktivitas WFH terbaru Anda.
                    </p>
                </div>
            </div>

            @if ($aktivitasWfh->isNotEmpty())
                <div class="mt-6 overflow-x-auto">
                    <table class="w-full min-w-[600px] text-left text-sm">
                        <thead>
                            <tr class="border-b border-slate-200 text-xs text-slate-500">
                                <th class="px-3 py-3 font-semibold">Tanggal WFH</th>
                                <th class="px-3 py-3 font-semibold">Sumber Jadwal</th>
                                <th class="px-3 py-3 font-semibold">Status</th>
                                <th class="px-3 py-3 font-semibold">Penghematan BBM</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach ($aktivitasWfh as $aktivitas)
                                <tr>
                                    <td class="px-3 py-4 font-medium text-slate-800">
                                        {{ \Carbon\Carbon::parse($aktivitas->tanggal_wfh)->translatedFormat('d F Y') }}
                                    </td>

                                    <td class="px-3 py-4 text-slate-600">
                                        {{ $aktivitas->sumber_jadwal }}
                                    </td>

                                    <td class="px-3 py-4">
                                        @if ($aktivitas->status_pelaksanaan === 'Terlaksana')
                                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                                                Terlaksana
                                            </span>
                                        @elseif ($aktivitas->status_pelaksanaan === 'Tidak Terlaksana')
                                            <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-red-700">
                                                Tidak Terlaksana
                                            </span>
                                        @else
                                            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-700">
                                                Terjadwal
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-3 py-4 text-slate-600">
                                        @if ($aktivitas->estimasi_bbm_liter !== null)
                                            {{ number_format((float) $aktivitas->estimasi_bbm_liter, 2, ',', '.') }} Liter
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="mt-6 rounded-xl bg-slate-50 p-5 text-center">
                    <p class="text-sm font-medium text-slate-600">
                        Belum ada aktivitas WFH.
                    </p>

                    <p class="mt-1 text-xs text-slate-400">
                        Aktivitas WFH Anda akan muncul di sini setelah jadwal tercatat.
                    </p>
                </div>
            @endif

        </div>
    </section>

    </div>

@endsection
