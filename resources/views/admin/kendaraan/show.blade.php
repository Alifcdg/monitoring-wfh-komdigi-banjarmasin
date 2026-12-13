@extends('layouts.app')

@section('title', 'Detail Kendaraan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Detail Kendaraan</h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap kendaraan yang terdaftar.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            {{-- Tombol Kembali --}}
            <a href="{{ route('admin.kendaraan.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Kembali
            </a>

            {{-- Tombol Edit --}}
            <a href="{{ route('admin.kendaraan.edit', $kendaraan->id_kendaraan) }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Edit Kendaraan
            </a>

            {{-- Tombol Hapus --}}
            <button type="button"
                onclick="document.getElementById('modal-hapus-kendaraan').classList.replace('hidden', 'flex')"
                class="inline-flex items-center justify-center rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">
                Hapus Kendaraan
            </button>

        </div>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Informasi Kendaraan --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <div class="mb-5">
            <h2 class="text-lg font-semibold text-gray-800">
                Informasi Kendaraan
            </h2>
            <p class="text-sm text-gray-500">
                Data identitas dan spesifikasi kendaraan.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

            <div>
                <p class="text-sm text-gray-500">Nama Kendaraan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $kendaraan->nama_kendaraan }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jenis Kendaraan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $kendaraan->jenis_kendaraan }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jenis BBM</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $kendaraan->jenis_bbm ?: '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Efisiensi Kendaraan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $kendaraan->efisiensi_km_per_liter !== null
                        ? number_format((float) $kendaraan->efisiensi_km_per_liter, 2, ',', '.') . ' km/liter'
                        : '—' }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm text-gray-500">Sumber Data Efisiensi</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $kendaraan->sumber_efisiensi ?: '—' }}
                </p>
            </div>

        </div>
    </div>

    {{-- Pegawai Pengguna Kendaraan --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 p-6">
            <h2 class="text-lg font-semibold text-gray-800">
                Pegawai Pengguna Kendaraan
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Daftar pegawai yang menggunakan kendaraan ini.
            </p>
        </div>

        <div class="p-6">

            @if ($kendaraan->pegawais->isNotEmpty())

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead>
                            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <th class="px-4 py-3">No.</th>
                                <th class="px-4 py-3">Nama Pegawai</th>
                                <th class="px-4 py-3">NIP</th>
                                <th class="px-4 py-3">Jabatan</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">

                            @foreach ($kendaraan->pegawais as $index => $pegawai)
                                <tr>
                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                        {{ $pegawai->nama }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $pegawai->nip ?: '—' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $pegawai->jabatan ?: '—' }}
                                    </td>

                                    <td class="px-4 py-3 text-sm text-gray-600">
                                        {{ $pegawai->status_pegawai }}
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

            @else

                <div class="py-8 text-center">
                    <p class="font-medium text-gray-700">
                        Belum ada pegawai yang menggunakan kendaraan ini.
                    </p>
                    <p class="mt-1 text-sm text-gray-500">
                        Informasi pegawai akan muncul setelah kendaraan dipilih pada profil pegawai.
                    </p>
                </div>

            @endif

        </div>
    </div>

</div>

{{-- Modal Konfirmasi Hapus --}}
<div id="modal-hapus-kendaraan"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 px-4 py-6">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

        {{-- Ikon Peringatan --}}
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-100">
            <svg class="h-7 w-7 text-red-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24">
                <path stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 9v4m0 4h.01M10.29 3.86l-7.4 12.82A2 2 0 004.62 19h14.76a2 2 0 001.73-3L13.73 3.86a2 2 0 00-3.44 0z"/>
            </svg>
        </div>

        {{-- Judul dan Pesan --}}
        <div class="mt-4 text-center">
            <h2 class="text-lg font-bold text-gray-800">
                Hapus Data Kendaraan?
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-500">
                Apakah kamu yakin ingin menghapus kendaraan
                <span class="font-semibold text-gray-800">
                    {{ $kendaraan->nama_kendaraan }}
                </span>?
                Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        {{-- Tombol Aksi --}}
        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-center">

            {{-- Batal --}}
            <button type="button"
                onclick="document.getElementById('modal-hapus-kendaraan').classList.replace('flex', 'hidden')"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Batal
            </button>

            {{-- Konfirmasi Hapus --}}
            <form action="{{ route('admin.kendaraan.destroy', $kendaraan->id_kendaraan) }}"
                method="POST">

                @csrf
                @method('DELETE')

                <button type="submit"
                    class="w-full rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-red-700">
                    Ya, Hapus
                </button>

            </form>

        </div>
    </div>
</div>
@endsection
