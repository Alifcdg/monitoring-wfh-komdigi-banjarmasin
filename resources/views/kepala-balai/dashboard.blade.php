@extends('layouts.app')

@section('title', 'Dashboard Kepala Balai')

@section('content')
@php
    $dataMingguan = collect($trenMingguan ?? []);
    $dataBulanan = collect($trenBulanan ?? []);

    $maksWfhMingguan = max(
        (float) $dataMingguan->max('jumlah_hari_wfh'),
        1
    );

    $maksBbmBulanan = max(
        (float) $dataBulanan->max('bbm_liter'),
        1
    );

    $formatAngka = function ($nilai, $desimal = 2) {
        if ($nilai === null) {
            return 'Belum tersedia';
        }

        return number_format((float) $nilai, $desimal, ',', '.');
    };

    $namaPeriode = [
        'minggu' => 'Mingguan',
        'bulan' => 'Bulanan',
        'tahun' => 'Tahunan',
        'kustom' => 'Kustom',
    ];
@endphp

<div class="space-y-8">

    {{-- Header Dashboard --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Dashboard Kepala Balai
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Ringkasan monitoring dan efisiensi pelaksanaan WFH.
            </p>
        </div>

        <div class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-3">
            <p class="text-xs font-medium text-blue-600">
                Periode Data
            </p>
            <p class="mt-1 text-sm font-semibold text-blue-800">
                {{ \Carbon\Carbon::parse($tanggalMulai)->format('d/m/Y') }}
                -
                {{ \Carbon\Carbon::parse($tanggalSelesai)->format('d/m/Y') }}
            </p>
        </div>
    </div>

    {{-- Filter Periode --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-4">
            <h2 class="font-semibold text-gray-800">
                Filter Periode
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Pilih rentang waktu untuk melihat ringkasan monitoring WFH.
            </p>
        </div>

        <form
            action="{{ route('kepala-balai.dashboard') }}"
            method="GET"
            class="space-y-5"
            id="filterDashboard"
        >
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">

                {{-- Pilihan Periode --}}
                <div class="w-full sm:max-w-xs">
                    <label for="periode" class="mb-2 block text-sm font-medium text-gray-700">
                        Pilih Periode
                    </label>

                    <select
                        name="periode"
                        id="periode"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="minggu" {{ $periode === 'minggu' ? 'selected' : '' }}>
                            Mingguan
                        </option>

                        <option value="bulan" {{ $periode === 'bulan' ? 'selected' : '' }}>
                            Bulanan
                        </option>

                        <option value="tahun" {{ $periode === 'tahun' ? 'selected' : '' }}>
                            Tahunan
                        </option>

                        <option value="kustom" {{ $periode === 'kustom' ? 'selected' : '' }}>
                            Kustom
                        </option>
                    </select>
                </div>

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Terapkan Filter
                </button>

                <a
                    href="{{ route('kepala-balai.dashboard') }}"
                    class="rounded-xl border border-gray-300 px-6 py-3 text-center text-sm font-medium text-gray-600 transition hover:bg-gray-50"
                >
                    Reset
                </a>

            </div>

            {{-- Tanggal Kustom --}}
            <div
                id="filterTanggalKustom"
                class="{{ $periode === 'kustom' ? '' : 'hidden' }} grid grid-cols-1 gap-5 border-t border-gray-100 pt-4 sm:grid-cols-2"
            >

                <div>
                    <label for="tanggal_mulai" class="mb-2 block text-sm font-medium text-gray-700">
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        value="{{ request('tanggal_mulai', $tanggalMulai) }}"
                        max="{{ now()->toDateString() }}"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label for="tanggal_selesai" class="mb-2 block text-sm font-medium text-gray-700">
                        Tanggal Selesai
                    </label>

                    <input
                        type="date"
                        name="tanggal_selesai"
                        id="tanggal_selesai"
                        value="{{ request('tanggal_selesai', $tanggalSelesai) }}"
                        min="{{ request('tanggal_mulai', $tanggalMulai) }}"
                        max="{{ now()->toDateString() }}"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

            </div>
        </form>
    </div>

    {{-- Ringkasan Utama --}}
    <div>
        <div class="mb-3">
            <h2 class="text-base font-semibold text-gray-700">
                Ringkasan WFH
            </h2>
            <p class="mt-1 text-xs text-gray-400">
                Periode {{ $namaPeriode[$periode] ?? 'Bulanan' }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Pegawai --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Total Pegawai</p>
                        <p class="mt-2 text-3xl font-bold text-gray-800">
                            {{ number_format($totalPegawai, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">
                            Pegawai terdaftar
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl">
                        👥
                    </div>
                </div>
            </div>

            {{-- Pelaksanaan WFH --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">WFH Terlaksana</p>
                        <p class="mt-2 text-3xl font-bold text-gray-800">
                            {{ number_format($ringkasan['total_hari_wfh'] ?? 0, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">
                            Pelaksanaan pada periode ini
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-xl">
                        📅
                    </div>
                </div>
            </div>

            {{-- Penghematan BBM --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Estimasi Hemat BBM</p>
                        <p class="mt-2 text-3xl font-bold text-gray-800">
                            {{ $formatAngka($ringkasan['total_penghematan_bbm_liter'] ?? null) }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">
                            Liter
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-xl">
                        ⛽
                    </div>
                </div>
            </div>

            {{-- Pengurangan Emisi --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">Pengurangan Emisi</p>
                        <p class="mt-2 text-3xl font-bold text-gray-800">
                            {{ $formatAngka($ringkasan['total_pengurangan_emisi_kg'] ?? null) }}
                        </p>
                        <p class="mt-1 text-xs text-gray-400">
                            Kg CO₂
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-xl">
                        🌱
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Efisiensi Lingkungan --}}
    <div>
        <h2 class="mb-3 text-base font-semibold text-gray-700">
            Hasil Efisiensi Lingkungan
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            {{-- Penghematan Air --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-50 text-xl">
                        💧
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Estimasi Penghematan Air
                        </p>
                        <p class="mt-1 text-2xl font-bold text-gray-800">
                            {{ $formatAngka($ringkasan['total_penghematan_air_liter'] ?? null) }}
                            <span class="text-sm font-medium text-gray-500">
                                Liter
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Penghematan Listrik --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-yellow-50 text-xl">
                        ⚡
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Estimasi Penghematan Listrik
                        </p>
                        <p class="mt-1 text-2xl font-bold text-gray-800">
                            {{ $formatAngka($ringkasan['total_penghematan_listrik_kwh'] ?? null) }}
                            <span class="text-sm font-medium text-gray-500">
                                kWh
                            </span>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Grafik Monitoring --}}
    <div>
        <div class="mb-3">
            <h2 class="text-base font-semibold text-gray-700">
                Grafik Monitoring WFH
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Perbandingan pelaksanaan WFH dan hasil efisiensi berdasarkan periode.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- Grafik Mingguan / Harian --}}
            @if (in_array($periode, ['bulan', 'minggu']))
                <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                    <div class="mb-5">
                        <h3 class="font-semibold text-gray-800">
                            {{ $periode === 'minggu'
                                ? 'Pelaksanaan WFH Harian'
                                : 'Pelaksanaan WFH Mingguan' }}
                        </h3>

                        <p class="mt-1 text-xs text-gray-400">
                            {{ $periode === 'minggu'
                                ? 'Rincian pelaksanaan WFH setiap hari pada minggu ini'
                                : 'Jumlah pelaksanaan WFH pada setiap minggu dalam bulan ini' }}
                        </p>
                    </div>

                    @if ($dataMingguan->isNotEmpty())
                        <div class="space-y-5">
                            @foreach ($dataMingguan as $item)
                                @php
                                    $jumlahWfh = (float) ($item['jumlah_hari_wfh'] ?? 0);
                                    $lebarBar = ($jumlahWfh / $maksWfhMingguan) * 100;
                                @endphp

                                <div>
                                    <div class="mb-2 flex items-center justify-between text-sm">
                                        <span class="font-medium text-gray-600">
                                            {{ $item['label'] ?? '-' }}
                                        </span>

                                        <span class="font-semibold text-gray-800">
                                            {{ number_format($jumlahWfh, 0, ',', '.') }}
                                        </span>
                                    </div>

                                    <div class="h-3 overflow-hidden rounded-full bg-gray-100">
                                        <div
                                            class="h-full rounded-full bg-blue-500 transition-all"
                                            style="width: {{ $lebarBar }}%"
                                        ></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex min-h-40 items-center justify-center text-center">
                            <p class="text-sm text-gray-400">
                                Belum ada data pelaksanaan WFH untuk ditampilkan.
                            </p>
                        </div>
                    @endif

                </div>
            @endif

            {{-- Grafik Bulanan --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">

                <div class="mb-5">
                    <h3 class="font-semibold text-gray-800">
                        Penghematan BBM Bulanan
                    </h3>

                    <p class="mt-1 text-xs text-gray-400">
                        Estimasi penghematan BBM berdasarkan bulan dalam periode terpilih
                    </p>
                </div>

                @if ($dataBulanan->isNotEmpty())
                    <div class="space-y-5">
                        @foreach ($dataBulanan as $item)
                            @php
                                $jumlahBbm = (float) ($item['bbm_liter'] ?? 0);
                                $lebarBar = ($jumlahBbm / $maksBbmBulanan) * 100;
                            @endphp

                            <div>
                                <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                                    <span class="font-medium text-gray-600">
                                        {{ $item['label'] ?? '-' }}
                                    </span>

                                    <span class="font-semibold text-gray-800">
                                        {{ $formatAngka($jumlahBbm) }} Liter
                                    </span>
                                </div>

                                <div class="h-3 overflow-hidden rounded-full bg-gray-100">
                                    <div
                                        class="h-full rounded-full bg-emerald-500 transition-all"
                                        style="width: {{ $lebarBar }}%"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex min-h-40 items-center justify-center text-center">
                        <p class="text-sm text-gray-400">
                            Belum ada data efisiensi BBM untuk ditampilkan.
                        </p>
                    </div>
                @endif

            </div>

        </div>
    </div>

    {{-- Informasi Perhitungan --}}
    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-6">
        <div class="flex items-start gap-3">
            <div class="text-xl">ℹ️</div>

            <div>
                <h3 class="text-sm font-semibold text-blue-900">
                    Informasi Perhitungan
                </h3>

                <p class="mt-1 text-sm leading-relaxed text-blue-800">
                    Ringkasan efisiensi dihitung berdasarkan data pelaksanaan
                    WFH dengan status Terlaksana pada periode yang ditampilkan.
                    Nilai penghematan merupakan estimasi berdasarkan data dan
                    rumus perhitungan yang digunakan oleh sistem.
                </p>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const periode = document.getElementById('periode');
    const filterTanggal = document.getElementById('filterTanggalKustom');

    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');

    function aturFilterTanggal() {
        const isKustom = periode.value === 'kustom';

        filterTanggal.classList.toggle('hidden', !isKustom);

        tanggalMulai.required = isKustom;
        tanggalSelesai.required = isKustom;
    }

    periode.addEventListener('change', aturFilterTanggal);

    tanggalMulai.addEventListener('change', function () {
        tanggalSelesai.min = tanggalMulai.value;

        if (tanggalSelesai.value && tanggalSelesai.value < tanggalMulai.value) {
            tanggalSelesai.value = tanggalMulai.value;
        }
    });

    aturFilterTanggal();
});
</script>
@endpush
