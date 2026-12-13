@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('admin.pengguna.index') }}"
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

        <h1 class="text-2xl font-bold text-gray-800">Tambah Pengguna</h1>
        <p class="text-sm text-gray-500 mt-1">
            Buat akun baru dan tentukan hak akses pengguna dalam sistem.
        </p>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-3xl">
        <form action="{{ route('admin.pengguna.store') }}" method="POST">
            @csrf

            <div class="space-y-5">
                {{-- Data Pegawai --}}
                <div>
                    <label for="pegawai_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Hubungkan dengan Data Pegawai
                    </label>

                    <select
                        name="pegawai_id"
                        id="pegawai_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Tidak dihubungkan dengan pegawai</option>

                        @foreach ($pegawais as $pegawai)
                            <option value="{{ $pegawai->id_pegawai }}"
                                {{ old('pegawai_id') == $pegawai->id_pegawai ? 'selected' : '' }}>
                                {{ $pegawai->nama }} - {{ $pegawai->nip ?? 'Tanpa NIP' }}
                            </option>
                        @endforeach
                    </select>

                    <p class="text-xs text-gray-500 mt-1">
                        Pilih data pegawai yang belum memiliki akun. Akun Admin dapat dibuat tanpa menghubungkan data pegawai.
                    </p>

                    @error('pegawai_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role --}}
                <div>
                    <label for="role_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Role Pengguna <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="role_id"
                        id="role_id"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Pilih Role</option>

                        @foreach ($roles as $role)
                            <option value="{{ $role->id_role }}"
                                {{ old('role_id') == $role->id_role ? 'selected' : '' }}>
                                {{ $role->nama_role }}
                            </option>
                        @endforeach
                    </select>

                    @error('role_id')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Informasi Akun --}}
                <div class="border-t border-gray-200 pt-5">
                    <h2 class="text-base font-semibold text-gray-800">Informasi Akun</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Masukkan username dan password untuk akun baru.
                    </p>
                </div>

                {{-- Username --}}
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Username <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        name="username"
                        id="username"
                        value="{{ old('username') }}"
                        required
                        maxlength="100"
                        placeholder="Masukkan username"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('username')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        required
                        minlength="8"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Konfirmasi Password <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        required
                        minlength="8"
                        placeholder="Ulangi password"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Status Akun --}}
                <div>
                    <label for="status_akun" class="block text-sm font-medium text-gray-700 mb-2">
                        Status Akun <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="status_akun"
                        id="status_akun"
                        required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="Aktif" {{ old('status_akun', 'Aktif') == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="Tidak Aktif" {{ old('status_akun') == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>

                    @error('status_akun')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                <a
                    href="{{ route('admin.pengguna.index') }}"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700"
                >
                    Simpan Pengguna
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
