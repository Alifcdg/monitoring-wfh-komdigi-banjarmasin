@extends('layouts.app')

@section('title', 'Edit Kendaraan')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Edit Kendaraan</h1>
            <p class="mt-1 text-sm text-gray-500">
                Perbarui informasi kendaraan yang terdaftar.
            </p>
        </div>

        <a href="{{ route('admin.kendaraan.show', $kendaraan->id_kendaraan) }}"
            class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Form Edit --}}
    <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

        <form action="{{ route('admin.kendaraan.update', $kendaraan->id_kendaraan) }}"
            method="POST" class="space-y-6">

            @csrf
            @method('PUT')

            {{-- Nama Kendaraan --}}
            <div>
                <label for="nama_kendaraan" class="mb-2 block text-sm font-medium text-gray-700">
                    Nama Kendaraan <span class="text-red-500">*</span>
                </label>

                <input type="text"
                    id="nama_kendaraan"
                    name="nama_kendaraan"
                    value="{{ old('nama_kendaraan', $kendaraan->nama_kendaraan) }}"
                    placeholder="Contoh: Honda Beat 2020"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                @error('nama_kendaraan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jenis Kendaraan --}}
            <div>
                <label for="jenis_kendaraan" class="mb-2 block text-sm font-medium text-gray-700">
                    Jenis Kendaraan <span class="text-red-500">*</span>
                </label>

                <select id="jenis_kendaraan"
                    name="jenis_kendaraan"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    <option value="">Pilih jenis kendaraan</option>

                    @foreach (['Motor', 'Mobil', 'Lainnya'] as $jenis)
                        <option value="{{ $jenis }}"
                            {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan) == $jenis ? 'selected' : '' }}>
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>

                @error('jenis_kendaraan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jenis BBM --}}
            <div>
                <label for="jenis_bbm" class="mb-2 block text-sm font-medium text-gray-700">
                    Jenis BBM
                </label>

                <select id="jenis_bbm"
                    name="jenis_bbm"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    <option value="">Pilih jenis BBM</option>

                    @foreach (['Pertalite', 'Pertamax', 'Pertamax Turbo', 'Solar', 'Dexlite', 'Pertamina Dex'] as $bbm)
                        <option value="{{ $bbm }}"
                            {{ old('jenis_bbm', $kendaraan->jenis_bbm) == $bbm ? 'selected' : '' }}>
                            {{ $bbm }}
                        </option>
                    @endforeach
                </select>

                @error('jenis_bbm')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Efisiensi --}}
            <div>
                <label for="efisiensi_km_per_liter" class="mb-2 block text-sm font-medium text-gray-700">
                    Efisiensi Kendaraan
                </label>

                <div class="flex items-center gap-3">
                    <input type="number"
                        id="efisiensi_km_per_liter"
                        name="efisiensi_km_per_liter"
                        value="{{ old('efisiensi_km_per_liter', $kendaraan->efisiensi_km_per_liter) }}"
                        step="0.01"
                        min="0.01"
                        placeholder="Contoh: 45.00"
                        class="min-w-0 flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                    <span class="shrink-0 text-sm text-gray-500">km/liter</span>
                </div>

                @error('efisiensi_km_per_liter')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-1 text-xs text-gray-500">
                    Kosongkan jika data efisiensi belum tersedia.
                </p>
            </div>

            {{-- Sumber Efisiensi --}}
            <div>
                <label for="sumber_efisiensi" class="mb-2 block text-sm font-medium text-gray-700">
                    Sumber Data Efisiensi
                </label>

                <input type="text"
                    id="sumber_efisiensi"
                    name="sumber_efisiensi"
                    value="{{ old('sumber_efisiensi', $kendaraan->sumber_efisiensi) }}"
                    placeholder="Contoh: Data spesifikasi kendaraan"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100">

                @error('sumber_efisiensi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">

                <a href="{{ route('admin.kendaraan.show', $kendaraan->id_kendaraan) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </div>
</div>
@endsection
