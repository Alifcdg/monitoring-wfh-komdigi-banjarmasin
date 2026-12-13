@extends('layouts.app')

@section('title', 'Pelaksanaan WFH')

@section('content')

<div class="space-y-8">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-900">
            Pelaksanaan WFH
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Lihat jadwal dan konfirmasi pelaksanaan Work From Home.
        </p>
    </div>

    {{-- NOTIFIKASI --}}
    @include('components.flash-message')

    {{-- VALIDASI --}}
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p class="font-semibold">Konfirmasi belum berhasil.</p>
            <ul class="mt-1 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- INFORMASI --}}
    <div class="rounded-xl border border-blue-100 bg-blue-50 p-5 sm:p-6">
        <div class="flex items-start gap-3">
            <div class="mt-0.5 text-blue-600">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 11v5m0-8h.01"/>
                </svg>
            </div>

            <div>
                <p class="text-sm font-semibold text-blue-900">
                    Informasi Konfirmasi WFH
                </p>
                <p class="mt-1 text-sm leading-6 text-blue-800">
                    Jadwal WFH setiap hari Jumat dibuat secara otomatis oleh sistem.
                    Pegawai dapat mengonfirmasi pelaksanaan WFH pada hari berikutnya
                    hingga pukul 23.59 dengan menekan tombol Konfirmasi Terlaksana.
                    Jika tidak melakukan konfirmasi sampai batas waktu tersebut,
                    status pelaksanaan akan otomatis berubah menjadi Tidak Terlaksana.
                </p>
            </div>
        </div>
    </div>

    {{-- FILTER PELAKSANAAN WFH --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-4">
            <h2 class="text-sm font-semibold text-slate-800">
                Filter Pelaksanaan WFH
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Cari jadwal berdasarkan status dan tanggal pelaksanaan WFH.
            </p>
        </div>

        <form action="{{ route('pegawai.pelaksanaan-wfh.index') }}" method="GET">
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-4">

                {{-- STATUS --}}
                <div>
                    <label for="status"
                           class="mb-2 block text-sm font-medium text-slate-700">
                        Status Pelaksanaan
                    </label>

                    <select name="status"
                            id="status"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">
                        <option value="">Semua Status</option>
                        <option value="Terjadwal" @selected(request('status') === 'Terjadwal')>
                            Terjadwal
                        </option>
                        <option value="Terlaksana" @selected(request('status') === 'Terlaksana')>
                            Terlaksana
                        </option>
                        <option value="Tidak Terlaksana" @selected(request('status') === 'Tidak Terlaksana')>
                            Tidak Terlaksana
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

                    <a href="{{ route('pegawai.pelaksanaan-wfh.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </section>

    {{-- DAFTAR PELAKSANAAN --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
            <h2 class="font-semibold text-slate-900">
                Daftar Pelaksanaan WFH
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Jadwal WFH yang tercatat untuk akun Anda.
            </p>
        </div>

        @if ($pelaksanaans->isEmpty())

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
                        Tidak Ada Jadwal Berstatus {{ request('status') }}
                    @elseif (request('tanggal_dari') || request('tanggal_sampai'))
                        Tidak Ada Jadwal pada Rentang Tanggal Ini
                    @else
                        Belum Ada Jadwal WFH
                    @endif
                </h3>

                <p class="mx-auto mt-1 max-w-sm text-sm text-slate-500">
                    @if (request('status') && (request('tanggal_dari') || request('tanggal_sampai')))
                        Tidak ditemukan jadwal dengan status {{ request('status') }} pada rentang tanggal yang dipilih.
                    @elseif (request('status'))
                        Saat ini belum ada jadwal WFH dengan status {{ request('status') }}.
                    @elseif (request('tanggal_dari') || request('tanggal_sampai'))
                        Tidak ditemukan jadwal WFH pada rentang tanggal yang dipilih. Silakan ubah filter tanggal.
                    @else
                        Jadwal pelaksanaan WFH Anda akan muncul di halaman ini.
                    @endif
                </p>
            </div>

        @else

            {{-- TABEL PELAKSANAAN --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1000px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-4 font-semibold">No.</th>
                            <th class="px-5 py-4 font-semibold">Tanggal WFH</th>
                            <th class="px-5 py-4 font-semibold">Sumber Jadwal</th>
                            <th class="px-5 py-4 font-semibold">Status</th>
                            <th class="px-5 py-4 font-semibold">Konfirmasi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        @foreach ($pelaksanaans as $pelaksanaan)
                            @php
                                $status = $pelaksanaan->status_pelaksanaan;

                                $tanggalWfh = \Carbon\Carbon::parse(
                                    $pelaksanaan->tanggal_wfh
                                );

                                $jadwalJumat = $tanggalWfh->isFriday();

                                $statusClass = match ($status) {
                                    'Terlaksana' => 'bg-green-50 text-green-700',
                                    'Tidak Terlaksana' => 'bg-red-50 text-red-700',
                                    default => 'bg-amber-50 text-amber-700',
                                };

                                $awalKonfirmasi = $tanggalWfh->copy()
                                    ->addDay()
                                    ->startOfDay();

                                $akhirKonfirmasi = $tanggalWfh->copy()
                                    ->addDay()
                                    ->endOfDay();

                                $sekarang = now();

                                $bisaKonfirmasi = $status === 'Terjadwal'
                                    && $sekarang->between(
                                        $awalKonfirmasi,
                                        $akhirKonfirmasi
                                    );

                                $belumWaktunya = $status === 'Terjadwal'
                                    && $sekarang->lt($awalKonfirmasi);

                                $waktuBerakhir = $status === 'Terjadwal'
                                    && $sekarang->gt($akhirKonfirmasi);
                            @endphp

                            <tr class="hover:bg-slate-50/70">

                                {{-- NOMOR --}}
                                <td class="px-5 py-4 text-slate-500">
                                    {{ $pelaksanaans->firstItem() + $loop->index }}
                                </td>

                                {{-- TANGGAL --}}
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-800">
                                        {{ $tanggalWfh->translatedFormat('d F Y') }}
                                    </p>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        {{ $tanggalWfh->translatedFormat('l') }}
                                    </p>
                                </td>

                                {{-- SUMBER JADWAL --}}
                                <td class="px-5 py-4">
                                    @if ($jadwalJumat)
                                        <span class="inline-flex rounded-full bg-purple-50 px-3 py-1 text-xs font-semibold text-purple-700">
                                            Jumat Otomatis
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                            Pengajuan WFH
                                        </span>
                                    @endif
                                </td>

                                {{-- STATUS --}}
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                        {{ $status }}
                                    </span>
                                </td>

                                {{-- KONFIRMASI --}}
                                <td class="px-5 py-4">
                                    @if ($bisaKonfirmasi)
                                        <form
                                            action="{{ route('pegawai.pelaksanaan-wfh.konfirmasi', $pelaksanaan->id_pelaksanaan) }}"
                                            method="POST"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <button
                                                type="submit"
                                                class="rounded-lg bg-green-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-green-700"
                                            >
                                                Konfirmasi Terlaksana
                                            </button>
                                        </form>

                                        <p class="mt-2 text-xs text-slate-400">
                                            Batas konfirmasi pukul 23.59 hari ini.
                                        </p>

                                    @elseif ($belumWaktunya)
                                        <span class="text-xs font-medium text-amber-600">
                                            Menunggu tanggal konfirmasi
                                        </span>

                                    @elseif ($waktuBerakhir)
                                        <span class="text-xs font-medium text-red-600">
                                            Menunggu pembaruan status otomatis
                                        </span>

                                    @else
                                        <span class="text-xs font-medium {{ $status === 'Terlaksana' ? 'text-green-700' : 'text-red-600' }}">
                                            @if ($status === 'Terlaksana')
                                                Sudah dikonfirmasi
                                            @else
                                                Tidak dikonfirmasi tepat waktu
                                            @endif
                                        </span>

                                        @if ($pelaksanaan->tanggal_konfirmasi)
                                            <p class="mt-1 text-xs text-slate-400">
                                                {{ $pelaksanaan->tanggal_konfirmasi->translatedFormat('d M Y, H:i') }}
                                            </p>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- INFORMASI DAN PAGINATION --}}
            <div class="flex flex-col gap-4 border-t border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">

                <p class="text-xs text-slate-500">
                    Menampilkan
                    <span class="font-semibold text-slate-800">
                        {{ $pelaksanaans->firstItem() ?? 0 }}
                    </span>
                    sampai
                    <span class="font-semibold text-slate-800">
                        {{ $pelaksanaans->lastItem() ?? 0 }}
                    </span>
                    dari
                    <span class="font-semibold text-slate-800">
                        {{ $pelaksanaans->total() }}
                    </span>
                    jadwal pelaksanaan WFH.
                </p>

                @if ($pelaksanaans->hasPages())
                    <div>
                        {{ $pelaksanaans->onEachSide(1)->links() }}
                    </div>
                @endif

            </div>

        @endif
    </section>

</div>
@endsection
