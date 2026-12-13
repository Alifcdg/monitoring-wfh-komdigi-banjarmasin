@extends('layouts.app')

@section('title', 'Data Kendaraan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Kendaraan</h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola data kendaraan yang digunakan oleh pegawai.
            </p>
        </div>

        <a href="{{ route('admin.kendaraan.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            + Tambah Kendaraan
        </a>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Kendaraan</p>
            <h2 class="mt-2 text-2xl font-bold text-gray-800">
                {{ $totalKendaraan }}
            </h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Pegawai Menggunakan Kendaraan</p>
            <h2 class="mt-2 text-2xl font-bold text-blue-600">
                {{ $totalPegawaiMenggunakanKendaraan }}
            </h2>
        </div>

    </div>

    {{-- Tabel Data Kendaraan --}}
    <div class="overflow-hidden rounded-xl bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h2 class="font-semibold text-gray-800">Daftar Kendaraan</h2>
        </div>

        {{-- Pencarian dan Filter --}}
        <form method="GET"
              action="{{ route('admin.kendaraan.index') }}"
              class="flex flex-col gap-3 p-5 sm:flex-row">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama kendaraan, jenis, atau BBM..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none sm:flex-1"
            >

            <select
                name="jenis_kendaraan"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"
            >
                <option value="">Semua Jenis Kendaraan</option>
                <option value="Motor" {{ request('jenis_kendaraan') == 'Motor' ? 'selected' : '' }}>
                    Motor
                </option>
                <option value="Mobil" {{ request('jenis_kendaraan') == 'Mobil' ? 'selected' : '' }}>
                    Mobil
                </option>
                <option value="Lainnya" {{ request('jenis_kendaraan') == 'Lainnya' ? 'selected' : '' }}>
                    Lainnya
                </option>
            </select>

            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
                Cari
            </button>

            <a
                href="{{ route('admin.kendaraan.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2 text-center text-sm font-medium text-gray-600 hover:bg-gray-50"
            >
                Reset
            </a>
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="whitespace-nowrap px-5 py-4">No.</th>
                        <th class="whitespace-nowrap px-5 py-4">Nama Kendaraan</th>
                        <th class="whitespace-nowrap px-5 py-4">Jenis Kendaraan</th>
                        <th class="whitespace-nowrap px-5 py-4">Jenis BBM</th>
                        <th class="whitespace-nowrap px-5 py-4">Efisiensi</th>
                        <th class="whitespace-nowrap px-5 py-4">Jumlah Pegawai</th>
                        <th class="whitespace-nowrap px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($kendaraans as $index => $kendaraan)
                        <tr class="hover:bg-gray-50">

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                {{ $kendaraans->firstItem() + $index }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 font-medium text-gray-800">
                                {{ $kendaraan->nama_kendaraan }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                {{ $kendaraan->jenis_kendaraan }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                {{ $kendaraan->jenis_bbm ?: '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                {{ $kendaraan->efisiensi_km_per_liter !== null
                                    ? $kendaraan->efisiensi_km_per_liter . ' km/liter'
                                    : '-' }}
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                {{ $kendaraan->pegawais_count }} pegawai
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a
                                    href="{{ route('admin.kendaraan.show', $kendaraan->id_kendaraan) }}"
                                    class="font-medium text-blue-600 hover:text-blue-800"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data kendaraan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($kendaraans->hasPages())
            <div class="border-t border-gray-100 p-5">
                {{ $kendaraans->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
