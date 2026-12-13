@extends('layouts.app')

@section('title', 'Riwayat Pengajuan WFH')

@section('content')

<div class="space-y-8">

    <!-- PAGE HEADING -->
    <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Riwayat Pengajuan WFH
            </h1>
            <p class="mt-1 text-sm text-slate-500">
                Lihat dan pantau status pengajuan WFH Anda.
            </p>
        </div>

        <a href="{{ route('pegawai.pengajuan-wfh.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
            <span class="text-lg leading-none">+</span>
            Buat Pengajuan
        </a>
    </section>

    {{-- NOTIFIKASI --}}
    @include('components.flash-message')

    {{-- FILTER RIWAYAT PENGAJUAN --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-4">
            <h2 class="text-sm font-semibold text-slate-800">
                Filter Riwayat Pengajuan
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Cari pengajuan berdasarkan status dan tanggal pengajuan.
            </p>
        </div>

        <form action="{{ route('pegawai.pengajuan-wfh.index') }}" method="GET">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

                {{-- STATUS --}}
                <div>
                    <label for="status"
                           class="mb-2 block text-sm font-medium text-slate-700">
                        Status Pengajuan
                    </label>

                    <select name="status"
                            id="status"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua Status</option>
                        <option value="Menunggu" @selected(request('status') === 'Menunggu')>
                            Menunggu
                        </option>
                        <option value="Disetujui" @selected(request('status') === 'Disetujui')>
                            Disetujui
                        </option>
                        <option value="Ditolak" @selected(request('status') === 'Ditolak')>
                            Ditolak
                        </option>
                    </select>
                </div>

                {{-- TANGGAL DARI --}}
                <div>
                    <label for="tanggal_dari"
                           class="mb-2 block text-sm font-medium text-slate-700">
                        Tanggal Dari
                    </label>

                    <input type="date"
                           name="tanggal_dari"
                           id="tanggal_dari"
                           value="{{ request('tanggal_dari') }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- TANGGAL SAMPAI --}}
                <div>
                    <label for="tanggal_sampai"
                           class="mb-2 block text-sm font-medium text-slate-700">
                        Tanggal Sampai
                    </label>

                    <input type="date"
                           name="tanggal_sampai"
                           id="tanggal_sampai"
                           value="{{ request('tanggal_sampai') }}"
                           min="{{ request('tanggal_dari') }}"
                           class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                </div>

                {{-- TOMBOL --}}
                <div class="flex items-end gap-2">
                    <button type="submit"
                            class="inline-flex flex-1 items-center justify-center rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('pegawai.pengajuan-wfh.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </section>

    <!-- PENGAJUAN TABLE -->
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
            <h2 class="font-semibold text-slate-900">
                Daftar Pengajuan
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Seluruh pengajuan WFH yang pernah Anda buat.
            </p>
        </div>

        @if ($pengajuans->isEmpty())

            {{-- EMPTY STATE --}}
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg class="h-7 w-7" viewBox="0 0 24 24"
                         fill="none" stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                </div>

                <h3 class="mt-4 text-sm font-semibold text-slate-800">
                    @if (request('status'))
                        Tidak Ada Pengajuan Berstatus {{ request('status') }}
                    @elseif (request('tanggal_dari') || request('tanggal_sampai'))
                        Tidak Ada Pengajuan pada Rentang Tanggal Ini
                    @else
                        Belum Ada Pengajuan WFH
                    @endif
                </h3>

                <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
                    @if (request('status') && (request('tanggal_dari') || request('tanggal_sampai')))
                        Tidak ditemukan pengajuan dengan status {{ request('status') }} pada rentang tanggal yang dipilih.
                    @elseif (request('status'))
                        Saat ini belum ada pengajuan WFH dengan status {{ request('status') }}.
                    @elseif (request('tanggal_dari') || request('tanggal_sampai'))
                        Tidak ditemukan pengajuan WFH pada rentang tanggal yang dipilih. Silakan ubah filter tanggal.
                    @else
                        Anda belum memiliki pengajuan WFH. Silakan buat pengajuan baru melalui tombol di atas.
                    @endif
                </p>
            </div>

        @else

            {{-- TABLE DATA --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-6 py-4">No.</th>
                            <th class="px-6 py-4">Periode WFH</th>
                            <th class="px-6 py-4">Keterangan</th>
                            <th class="px-6 py-4">Tanggal Pengajuan</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($pengajuans as $index => $pengajuan)
                            <tr class="transition hover:bg-slate-50">

                                {{-- NOMOR --}}
                                <td class="px-6 py-4 text-slate-500">
                                    {{ $pengajuans->firstItem() + $index }}
                                </td>

                                {{-- PERIODE WFH --}}
                                <td class="px-6 py-4 font-medium text-slate-800">
                                    {{ $pengajuan->tanggal_mulai->format('d M Y') }}
                                    <span class="text-slate-400">s/d</span>
                                    {{ $pengajuan->tanggal_selesai->format('d M Y') }}
                                </td>

                                {{-- KETERANGAN --}}
                                <td class="max-w-xs px-6 py-4 text-slate-600">
                                    {{ $pengajuan->keterangan ?: '-' }}
                                </td>

                                {{-- TANGGAL PENGAJUAN --}}
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $pengajuan->created_at?->format('d M Y') ?? '-' }}
                                </td>

                                {{-- STATUS --}}
                                <td class="px-6 py-4">
                                    @php
                                        $statusClass = match ($pengajuan->status) {
                                            'Disetujui' => 'bg-green-50 text-green-700',
                                            'Ditolak' => 'bg-red-50 text-red-700',
                                            default => 'bg-amber-50 text-amber-700',
                                        };
                                    @endphp

                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ $pengajuan->status }}
                                    </span>
                                </td>

                                {{-- AKSI --}}
                                <td class="px-6 py-4">
                                    @if ($pengajuan->status === 'Menunggu')
                                        <div class="flex items-center justify-center gap-2">

                                            {{-- EDIT BUTTON --}}
                                            <a href="{{ route('pegawai.pengajuan-wfh.edit', $pengajuan->id_pengajuan) }}"
                                               class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                                     fill="none" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          d="m16 4 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z"/>
                                                </svg>
                                                Edit
                                            </a>

                                            {{-- DELETE BUTTON --}}
                                            <form action="{{ route('pegawai.pengajuan-wfh.destroy', $pengajuan->id_pengajuan) }}"
                                                  method="POST"
                                                  class="form-hapus">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button"
                                                        onclick="bukaModalHapus(this)"
                                                        class="inline-flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-100">
                                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                                         fill="none" stroke="currentColor" stroke-width="2">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>
                                    @else
                                        <div class="text-center text-xs text-slate-400">
                                            -
                                        </div>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- INFORMASI DAN PAGINATION --}}
            <div class="flex flex-col gap-4 border-t border-slate-100 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">

                <p class="text-xs text-slate-500">
                    Menampilkan
                    <span class="font-semibold text-slate-700">{{ $pengajuans->firstItem() }}</span>
                    sampai
                    <span class="font-semibold text-slate-700">{{ $pengajuans->lastItem() }}</span>
                    dari
                    <span class="font-semibold text-slate-700">{{ $pengajuans->total() }}</span>
                    pengajuan WFH
                </p>

                <div>
                    {{ $pengajuans->onEachSide(1)->links() }}
                </div>

            </div>

        @endif

    </section>

    </div>

    <!-- DELETE CONFIRMATION MODAL -->
    <div id="modalHapus"
         class="fixed inset-0 z-[9999] hidden items-center justify-center bg-black/40 px-4">

        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-2xl">

            <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-100">
                <svg class="h-7 w-7 text-red-600"
                     fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16"/>
                </svg>
            </div>

            <h3 class="text-center text-lg font-bold text-gray-800">
                Hapus Pengajuan WFH?
            </h3>

            <p class="mt-2 text-center text-sm leading-relaxed text-gray-500">
                Apakah kamu yakin ingin menghapus pengajuan ini?
                Data yang sudah dihapus tidak dapat dikembalikan.
            </p>

            <div class="mt-6 flex gap-3">

                <button type="button"
                        onclick="tutupModalHapus()"
                        class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-100">
                    Batal
                </button>

                <button type="button"
                        id="tombolKonfirmasiHapus"
                        class="flex-1 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700">
                    Ya, Hapus
                </button>

            </div>
        </div>
    </div>

    <!-- JAVASCRIPT -->
    <script>
        let formYangAkanDihapus = null;

        const modalHapus = document.getElementById('modalHapus');

        // Pindahkan modal langsung ke body agar tidak dibatasi container
        document.body.appendChild(modalHapus);

        function bukaModalHapus(button) {
            formYangAkanDihapus = button.closest('form');

            modalHapus.classList.remove('hidden');
            modalHapus.classList.add('flex');

            document.body.style.overflow = 'hidden';
        }

        function tutupModalHapus() {
            modalHapus.classList.add('hidden');
            modalHapus.classList.remove('flex');

            document.body.style.overflow = '';

            formYangAkanDihapus = null;
        }

        document.getElementById('tombolKonfirmasiHapus')
            .addEventListener('click', function () {
                if (formYangAkanDihapus) {
                    formYangAkanDihapus.submit();
                }
            });

        modalHapus.addEventListener('click', function (event) {
            if (event.target === modalHapus) {
                tutupModalHapus();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && !modalHapus.classList.contains('hidden')) {
                tutupModalHapus();
            }
        });
    </script>

@endsection
