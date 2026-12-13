@extends('layouts.app')

@section('title', 'Tambah Pegawai')

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('admin.pegawai.index') }}"
               class="inline-flex items-center gap-2 text-sm font-medium text-gray-600 hover:text-blue-600 transition">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-4 h-4"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
        </div>

        <h1 class="text-2xl font-bold text-gray-800">Tambah Pegawai</h1>
        <p class="text-sm text-gray-500 mt-1">
            Masukkan informasi pegawai yang akan didaftarkan.
        </p>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-3xl">
        <form action="{{ route('admin.pegawai.store') }}" method="POST">
            @csrf

            <div class="space-y-5">
                {{-- Nama Pegawai --}}
                <div>
                    <label for="nama" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Pegawai <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        placeholder="Masukkan nama lengkap pegawai"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required
                    >
                    @error('nama')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- NIP --}}
                <div>
                    <label for="nip" class="block text-sm font-medium text-gray-700 mb-2">
                        NIP
                    </label>
                    <input
                        type="text"
                        id="nip"
                        name="nip"
                        value="{{ old('nip') }}"
                        placeholder="Masukkan NIP pegawai"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                    @error('nip')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jabatan --}}
                <div>
                    <label for="jabatan" class="block text-sm font-medium text-gray-700 mb-2">
                        Jabatan
                    </label>
                    <input
                        type="text"
                        id="jabatan"
                        name="jabatan"
                        value="{{ old('jabatan') }}"
                        placeholder="Masukkan jabatan pegawai"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                    @error('jabatan')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Unit Kerja --}}
                <div>
                    <label for="unit_kerja" class="block text-sm font-medium text-gray-700 mb-2">
                        Unit Kerja
                    </label>
                    <input
                        type="text"
                        id="unit_kerja"
                        name="unit_kerja"
                        value="{{ old('unit_kerja') }}"
                        placeholder="Masukkan unit kerja pegawai"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                    @error('unit_kerja')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Status Pegawai --}}
                <div>
                    <label for="status_pegawai" class="block text-sm font-medium text-gray-700 mb-2">
                        Status Pegawai <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="status_pegawai"
                        name="status_pegawai"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required
                    >
                        <option value="">Pilih Status</option>
                        <option value="Aktif" {{ old('status_pegawai') == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Tidak Aktif" {{ old('status_pegawai') == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>
                    @error('status_pegawai')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                <a
                    href="{{ route('admin.pegawai.index') }}"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700"
                >
                    Simpan Pegawai
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
