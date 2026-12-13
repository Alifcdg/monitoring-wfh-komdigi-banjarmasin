@extends('layouts.app')

@section('title', 'Monitoring WFH')

@section('content')
<div class="space-y-8">

    {{-- Header Halaman --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Monitoring WFH
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Pemantauan data pelaksanaan Work From Home seluruh pegawai.
        </p>
    </div>

    {{-- Ringkasan Data --}}
    <div>
        <h2 class="mb-3 text-base font-semibold text-gray-700">
            Ringkasan Pelaksanaan WFH
        </h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            {{-- Total Data --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">
                            Total Pelaksanaan
                        </p>

                        <p class="mt-2 text-3xl font-bold text-gray-800">
                            {{ number_format($totalData, 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Seluruh data sesuai periode
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-xl">
                        📋
                    </div>
                </div>
            </div>

            {{-- Terlaksana --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">
                            WFH Terlaksana
                        </p>

                        <p class="mt-2 text-3xl font-bold text-green-600">
                            {{ number_format($totalTerlaksana, 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Pelaksanaan berhasil
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-green-50 text-xl">
                        ✓
                    </div>
                </div>
            </div>

            {{-- Status Lainnya --}}
            <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500">
                            Status Lainnya
                        </p>

                        <p class="mt-2 text-3xl font-bold text-orange-500">
                            {{ number_format($totalStatusLainnya, 0, ',', '.') }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            Selain status Terlaksana
                        </p>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-50 text-xl">
                        ⏳
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Filter dan Pencarian --}}
    <div class="rounded-2xl border border-gray-100 bg-white p-6 shadow-sm sm:p-8">

        <div class="mb-5">
            <h2 class="font-semibold text-gray-800">
                Filter dan Pencarian Data
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Temukan data pelaksanaan WFH berdasarkan periode, pegawai, atau status.
            </p>
        </div>

        <form
            action="{{ route('kepala-balai.monitoring-wfh.index') }}"
            method="GET"
            class="space-y-5"
        >

            {{-- Rentang Tanggal --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="tanggal_mulai" class="mb-2 block text-sm font-medium text-gray-700">
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        id="tanggal_mulai"
                        value="{{ $tanggalMulai }}"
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
                        value="{{ $tanggalSelesai }}"
                        min="{{ $tanggalMulai }}"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

            </div>

            {{-- Pencarian dan Status --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                <div>
                    <label for="search" class="mb-2 block text-sm font-medium text-gray-700">
                        Cari Pegawai
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        value="{{ $search }}"
                        placeholder="Masukkan nama atau NIP pegawai..."
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                <div>
                    <label for="status" class="mb-2 block text-sm font-medium text-gray-700">
                        Status Pelaksanaan
                    </label>

                    <select
                        name="status"
                        id="status"
                        class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Semua Status</option>

                        <option value="Terjadwal" {{ $status === 'Terjadwal' ? 'selected' : '' }}>
                            Terjadwal
                        </option>

                        <option value="Terlaksana" {{ $status === 'Terlaksana' ? 'selected' : '' }}>
                            Terlaksana
                        </option>

                        <option value="Tidak Terlaksana" {{ $status === 'Tidak Terlaksana' ? 'selected' : '' }}>
                            Tidak Terlaksana
                        </option>
                    </select>
                </div>

            </div>

            {{-- Tombol Filter --}}
            <div class="flex flex-col gap-3 border-t border-gray-100 pt-4 sm:flex-row sm:items-center">

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Terapkan Filter
                </button>

                <a
                    href="{{ route('kepala-balai.monitoring-wfh.index') }}"
                    class="rounded-xl border border-gray-300 px-6 py-3 text-center text-sm font-medium text-gray-600 transition hover:bg-gray-50"
                >
                    Reset
                </a>

            </div>

        </form>
    </div>

    {{-- Tabel Data WFH --}}
    <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">

        {{-- Header Tabel --}}
        <div class="border-b border-gray-100 px-5 py-5">
            <h2 class="font-semibold text-gray-800">
                Data Pelaksanaan WFH
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Daftar pelaksanaan WFH berdasarkan data yang tersimpan dalam sistem.
            </p>
        </div>

        {{-- Tabel --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[1000px] text-left text-sm">

                <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-5 py-4 font-semibold">
                            No.
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Pegawai
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Tanggal WFH
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Sumber Jadwal
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Jarak PP
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Estimasi BBM
                        </th>

                        <th class="px-5 py-4 font-semibold">
                            Status
                        </th>

                        <th class="px-5 py-4 text-center font-semibold">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">

                    @forelse ($pelaksanaanWfh as $index => $item)

                        <tr class="transition hover:bg-gray-50">

                            {{-- Nomor --}}
                            <td class="px-5 py-4 text-gray-500">
                                {{ $pelaksanaanWfh->firstItem() + $index }}
                            </td>

                            {{-- Identitas Pegawai --}}
                            <td class="px-5 py-4">
                                @if ($item->pegawai)
                                    <div class="font-semibold text-gray-800">
                                        {{ $item->pegawai->nama }}
                                    </div>

                                    <div class="mt-1 text-xs text-gray-500">
                                        NIP: {{ $item->pegawai->nip ?: '-' }}
                                    </div>
                                @else
                                    <span class="text-gray-400">
                                        Data pegawai tidak tersedia
                                    </span>
                                @endif
                            </td>

                            {{-- Tanggal WFH --}}
                            <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                                {{ $item->tanggal_wfh
                                    ? $item->tanggal_wfh->translatedFormat('d F Y')
                                    : '-' }}
                            </td>

                            {{-- Sumber Jadwal --}}
                            <td class="px-5 py-4 text-gray-600">
                                {{ $item->sumber_jadwal
                                    ? str_replace('_', ' ', $item->sumber_jadwal)
                                    : '-' }}
                            </td>

                            {{-- Jarak PP --}}
                            <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                                @if ($item->jarak_pp_km !== null)
                                    {{ number_format((float) $item->jarak_pp_km, 2, ',', '.') }}
                                    km
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Estimasi BBM --}}
                            <td class="px-5 py-4 whitespace-nowrap text-gray-600">
                                @if ($item->estimasi_bbm_liter !== null)
                                    {{ number_format((float) $item->estimasi_bbm_liter, 3, ',', '.') }}
                                    L
                                @else
                                    -
                                @endif
                            </td>

                            {{-- Status --}}
                            <td class="px-5 py-4 whitespace-nowrap">
                                @if ($item->status_pelaksanaan === 'Terlaksana')
                                    <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                        Terlaksana
                                    </span>
                                @elseif ($item->status_pelaksanaan === 'Terjadwal')
                                    <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Terjadwal
                                    </span>
                                @elseif ($item->status_pelaksanaan === 'Tidak Terlaksana')
                                    <span class="inline-flex items-center rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-700">
                                        Tidak Terlaksana
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-600">
                                        {{ $item->status_pelaksanaan ?? 'Belum diketahui' }}
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a
                                    href="{{ route('kepala-balai.monitoring-wfh.show', ['id' => $item->id_pelaksanaan] + request()->query()) }}"
                                    class="font-medium text-blue-600 hover:text-blue-800"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-5 py-12 text-center">

                                <div class="flex flex-col items-center">
                                    <div class="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-gray-100 text-2xl">
                                        📋
                                    </div>

                                    <p class="font-semibold text-gray-700">
                                        Data pelaksanaan WFH tidak ditemukan
                                    </p>

                                    <p class="mt-1 text-sm text-gray-400">
                                        Coba ubah filter atau kata kunci pencarian.
                                    </p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($pelaksanaanWfh->hasPages() || $pelaksanaanWfh->total() > 0)
            <div class="flex flex-col gap-3 border-t border-gray-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-sm text-gray-500">
                    Menampilkan
                    <span class="font-semibold text-gray-700">
                        {{ $pelaksanaanWfh->firstItem() ?? 0 }}
                        -
                        {{ $pelaksanaanWfh->lastItem() ?? 0 }}
                    </span>
                    dari
                    <span class="font-semibold text-gray-700">
                        {{ $pelaksanaanWfh->total() }}
                    </span>
                    data
                </p>

                <div>
                    {{ $pelaksanaanWfh->links() }}
                </div>

            </div>
        @endif

    </div>

    {{-- Informasi Halaman --}}
    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-6">
        <div class="flex items-start gap-3">
            <div class="text-xl">ℹ️</div>

            <div>
                <h3 class="text-sm font-semibold text-blue-900">
                    Informasi Monitoring
                </h3>

                <p class="mt-1 text-sm leading-relaxed text-blue-800">
                    Halaman ini digunakan untuk memantau data pelaksanaan
                    WFH seluruh pegawai. Informasi yang ditampilkan bersifat
                    monitoring dan tidak menyediakan fitur untuk mengubah
                    maupun menghapus data pelaksanaan.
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
