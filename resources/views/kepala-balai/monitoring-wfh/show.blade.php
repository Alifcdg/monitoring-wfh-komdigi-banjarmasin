@extends('layouts.app')

@section('title', 'Detail Monitoring WFH')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Detail Pelaksanaan WFH
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Informasi lengkap pelaksanaan WFH pegawai.
            </p>
        </div>

        <a href="{{ route('kepala-balai.monitoring-wfh.index', request()->query()) }}"
            class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
            Kembali
        </a>
    </div>

    {{-- Informasi Pegawai --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-800">
            Informasi Pegawai
        </h2>

        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <p class="text-sm text-slate-500">Nama Pegawai</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $pelaksanaanWfh->pegawai->nama ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">NIP</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $pelaksanaanWfh->pegawai->nip ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Jabatan</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $pelaksanaanWfh->pegawai->jabatan ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Unit Kerja</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $pelaksanaanWfh->pegawai->unit_kerja ?? '—' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Informasi Pelaksanaan --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-800">
            Informasi Pelaksanaan
        </h2>

        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <p class="text-sm text-slate-500">Tanggal WFH</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $pelaksanaanWfh->tanggal_wfh?->translatedFormat('d F Y') ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Sumber Jadwal</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $pelaksanaanWfh->sumber_jadwal ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Status Pelaksanaan</p>
                <div class="mt-2">
                    @if ($pelaksanaanWfh->status_pelaksanaan === 'Terlaksana')
                        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                            Terlaksana
                        </span>
                    @elseif ($pelaksanaanWfh->status_pelaksanaan === 'Terjadwal')
                        <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                            Terjadwal
                        </span>
                    @elseif ($pelaksanaanWfh->status_pelaksanaan === 'Tidak Terlaksana')
                        <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                            Tidak Terlaksana
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                            {{ $pelaksanaanWfh->status_pelaksanaan ?? 'Belum diketahui' }}
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-sm text-slate-500">Tanggal Konfirmasi</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $pelaksanaanWfh->tanggal_konfirmasi?->translatedFormat('d F Y, H:i') ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Dikonfirmasi Oleh</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $pelaksanaanWfh->dikonfirmasiOleh->username ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Catatan</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $pelaksanaanWfh->catatan ?: 'Tidak ada catatan.' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Rincian Efisiensi --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-800">
            Rincian Efisiensi
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Estimasi efisiensi yang dihasilkan dari pelaksanaan WFH.
        </p>

        <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Jarak PP</p>
                <p class="mt-2 text-xl font-bold text-slate-800">
                    {{ number_format((float) $pelaksanaanWfh->jarak_pp_km, 2, ',', '.') }}
                    <span class="text-sm font-medium">km</span>
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Efisiensi Kendaraan</p>
                <p class="mt-2 text-xl font-bold text-slate-800">
                    {{ number_format((float) $pelaksanaanWfh->efisiensi_km_per_liter, 2, ',', '.') }}
                    <span class="text-sm font-medium">km/liter</span>
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Penghematan BBM</p>
                <p class="mt-2 text-xl font-bold text-slate-800">
                    {{ number_format((float) $pelaksanaanWfh->estimasi_bbm_liter, 3, ',', '.') }}
                    <span class="text-sm font-medium">liter</span>
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Faktor Emisi</p>
                <p class="mt-2 text-xl font-bold text-slate-800">
                    {{ number_format((float) $pelaksanaanWfh->faktor_emisi_kg_per_liter, 3, ',', '.') }}
                    <span class="text-sm font-medium">kg/liter</span>
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Penghematan Air</p>
                <p class="mt-2 text-xl font-bold text-slate-800">
                    {{ number_format((float) $pelaksanaanWfh->estimasi_air_liter, 2, ',', '.') }}
                    <span class="text-sm font-medium">liter</span>
                </p>
            </div>

            <div class="rounded-xl bg-slate-50 p-4">
                <p class="text-sm text-slate-500">Penghematan Listrik</p>
                <p class="mt-2 text-xl font-bold text-slate-800">
                    {{ number_format((float) $pelaksanaanWfh->estimasi_listrik_kwh, 2, ',', '.') }}
                    <span class="text-sm font-medium">kWh</span>
                </p>
            </div>

        </div>
    </div>

    {{-- Footer Halaman --}}
    <div class="border-t border-gray-200 pt-6 text-center">
        <p class="text-xs text-gray-400">
            © 2026 BLSDM Komdigi Banjarmasin
        </p>
    </div>

</div>
@endsection
