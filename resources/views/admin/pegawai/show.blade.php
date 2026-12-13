@extends('layouts.app')

@section('title', 'Detail Pegawai')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Detail Pegawai</h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap pegawai.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">

            {{-- Tombol Kembali --}}
            <a href="{{ route('admin.pegawai.index') }}"
                class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                Kembali
            </a>

            {{-- Tombol Edit --}}
            <a href="{{ route('admin.pegawai.edit', $pegawai->id_pegawai) }}"
                class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Edit Data
            </a>

        </div>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Informasi Pegawai --}}
    <div class="max-w-4xl space-y-5">

        {{-- Identitas Pegawai --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-gray-500">Nama Pegawai</p>
                    <h2 class="mt-1 text-xl font-bold text-gray-800">
                        {{ $pegawai->nama }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">
                        NIP: {{ $pegawai->nip ?? '—' }}
                    </p>
                </div>

                @if ($pegawai->status_pegawai === 'Aktif')
                    <span class="inline-flex whitespace-nowrap rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                        Aktif
                    </span>
                @else
                    <span class="inline-flex whitespace-nowrap rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                        {{ $pegawai->status_pegawai }}
                    </span>
                @endif
            </div>
        </div>

        {{-- Informasi Kepegawaian --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="mb-5 text-lg font-semibold text-gray-800">
                Informasi Kepegawaian
            </h3>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <p class="text-sm text-gray-500">Jabatan</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $pegawai->jabatan ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Unit Kerja</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $pegawai->unit_kerja ?? '—' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Informasi Kendaraan dan Domisili --}}
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h3 class="mb-5 text-lg font-semibold text-gray-800">
                Informasi Kendaraan dan Domisili
            </h3>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <p class="text-sm text-gray-500">Alamat Rumah</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $pegawai->alamat_rumah ?? '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Jarak ke Kantor</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $pegawai->jarak_kantor_km !== null ? $pegawai->jarak_kantor_km . ' km' : '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-gray-500">Kendaraan</p>
                    <p class="mt-1 font-medium text-gray-800">
                        {{ $pegawai->kendaraan?->nama_kendaraan ?? '—' }}
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
