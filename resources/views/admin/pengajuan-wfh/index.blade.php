@extends('layouts.app')

@section('title', 'Pengajuan WFH')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Pengajuan WFH</h1>
        <p class="mt-1 text-sm text-gray-500">
            Kelola dan pantau pengajuan WFH pegawai.
        </p>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Pengajuan</p>
            <h2 class="mt-2 text-2xl font-bold text-gray-800">
                {{ $totalPengajuan }}
            </h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Menunggu Verifikasi</p>
            <h2 class="mt-2 text-2xl font-bold text-yellow-600">
                {{ $pengajuanMenunggu }}
            </h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Disetujui</p>
            <h2 class="mt-2 text-2xl font-bold text-green-600">
                {{ $pengajuanDisetujui }}
            </h2>
        </div>

        <div class="rounded-xl bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Ditolak</p>
            <h2 class="mt-2 text-2xl font-bold text-red-600">
                {{ $pengajuanDitolak }}
            </h2>
        </div>

    </div>

    {{-- Daftar Pengajuan --}}
    <div class="overflow-hidden rounded-xl bg-white shadow-sm">

        <div class="border-b border-gray-100 p-5">
            <h2 class="font-semibold text-gray-800">Daftar Pengajuan Pegawai</h2>
        </div>

        {{-- Pencarian dan Filter --}}
        <form method="GET" action="{{ route('admin.pengajuan-wfh.index') }}"
              class="flex flex-col gap-3 p-5 sm:flex-row">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau NIP pegawai..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none sm:flex-1"
            >

            <select
                name="status"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"
            >
                <option value="">Semua Status</option>
                <option value="Menunggu" {{ request('status') == 'Menunggu' ? 'selected' : '' }}>
                    Menunggu
                </option>
                <option value="Disetujui" {{ request('status') == 'Disetujui' ? 'selected' : '' }}>
                    Disetujui
                </option>
                <option value="Ditolak" {{ request('status') == 'Ditolak' ? 'selected' : '' }}>
                    Ditolak
                </option>
            </select>

            <button
                type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
                Cari
            </button>

            <a
                href="{{ route('admin.pengajuan-wfh.index') }}"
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
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Pegawai</th>
                        <th class="px-5 py-4">Tanggal WFH</th>
                        <th class="px-5 py-4">Keterangan</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($pengajuan as $index => $item)
                        <tr class="hover:bg-gray-50">

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                {{ $pengajuan->firstItem() + $index }}
                            </td>

                            <td class="px-5 py-4">
                                <p class="font-medium text-gray-800">
                                    {{ $item->pegawai->nama ?? 'Pegawai tidak ditemukan' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $item->pegawai->nip ?? '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                {{ $item->tanggal_mulai?->format('d M Y') ?? '-' }}
                                <span class="text-gray-400">s/d</span>
                                {{ $item->tanggal_selesai?->format('d M Y') ?? '-' }}
                            </td>

                            <td class="max-w-xs px-5 py-4 text-gray-600">
                                <p class="line-clamp-2">
                                    {{ $item->keterangan ?: '-' }}
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4">
                                @if ($item->status === 'Menunggu')
                                    <span class="inline-flex rounded-full bg-yellow-100 px-3 py-1 text-xs font-medium text-yellow-700">
                                        Menunggu
                                    </span>
                                @elseif ($item->status === 'Disetujui')
                                    <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Disetujui
                                    </span>
                                @elseif ($item->status === 'Ditolak')
                                    <span class="inline-flex rounded-full bg-red-100 px-3 py-1 text-xs font-medium text-red-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        {{ $item->status }}
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-center">
                                <a
                                    href="{{ route('admin.pengajuan-wfh.show', $item->id_pengajuan) }}"
                                    class="font-medium text-blue-600 hover:text-blue-800"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data pengajuan WFH.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($pengajuan->hasPages())
            <div class="border-t border-gray-100 p-5">
                {{ $pengajuan->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
