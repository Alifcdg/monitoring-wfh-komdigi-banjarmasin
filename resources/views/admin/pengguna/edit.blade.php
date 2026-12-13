@extends('layouts.app')

@section('title', 'Edit Pengguna')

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

        <h1 class="text-2xl font-bold text-gray-800">Edit Pengguna</h1>
        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi akun dan hak akses pengguna.
        </p>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Form Edit Pengguna --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-3xl">
        <form action="{{ route('admin.pengguna.update', $user->id_user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                {{-- Data Pegawai --}}
                <div>
                    <label for="pegawai_id" class="block text-sm font-medium text-gray-700 mb-2">
                        Hubungkan dengan Data Pegawai
                    </label>

                    <select name="pegawai_id" id="pegawai_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Tidak dihubungkan dengan pegawai</option>

                        @foreach ($pegawais as $pegawai)
                            <option value="{{ $pegawai->id_pegawai }}"
                                {{ old('pegawai_id', $user->pegawai_id) == $pegawai->id_pegawai ? 'selected' : '' }}>
                                {{ $pegawai->nama }} - {{ $pegawai->nip ?? 'Tanpa NIP' }}
                            </option>
                        @endforeach
                    </select>

                    <p class="text-xs text-gray-500 mt-1">
                        Pilih data pegawai yang belum memiliki akun atau pertahankan pegawai yang saat ini terhubung.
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

                    <select name="role_id" id="role_id" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="">Pilih Role</option>

                        @foreach ($roles as $role)
                            <option value="{{ $role->id_role }}"
                                {{ old('role_id', $user->role_id) == $role->id_role ? 'selected' : '' }}>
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
                        Perbarui username akun pengguna.
                    </p>
                </div>

                {{-- Username --}}
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700 mb-2">
                        Username <span class="text-red-500">*</span>
                    </label>

                    <input type="text" name="username" id="username"
                        value="{{ old('username', $user->username) }}"
                        required maxlength="100"
                        placeholder="Masukkan username"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('username')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Informasi Password --}}
                <div class="rounded-lg bg-blue-50 border border-blue-100 p-4">
                    <p class="text-sm font-medium text-blue-800">
                        Informasi Password
                    </p>
                    <p class="text-sm text-blue-700 mt-1">
                        Password tidak diubah melalui formulir ini. Gunakan bagian Reset Password di bawah untuk mengganti password pengguna.
                    </p>
                </div>

                {{-- Status Akun --}}
                <div>
                    <label for="status_akun" class="block text-sm font-medium text-gray-700 mb-2">
                        Status Akun <span class="text-red-500">*</span>
                    </label>

                    <select name="status_akun" id="status_akun" required
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option value="Aktif"
                            {{ old('status_akun', $user->status_akun) == 'Aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="Tidak Aktif"
                            {{ old('status_akun', $user->status_akun) == 'Tidak Aktif' ? 'selected' : '' }}>
                            Tidak Aktif
                        </option>
                    </select>

                    @error('status_akun')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tombol Edit --}}
            <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                <a href="{{ route('admin.pengguna.index') }}"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Form Reset Password --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-3xl mt-6">
        <div class="mb-5">
            <h2 class="text-lg font-semibold text-gray-800">Reset Password</h2>
            <p class="text-sm text-gray-500 mt-1">
                Ganti password untuk akun {{ $user->username }}.
            </p>
        </div>

        <div class="rounded-lg bg-amber-50 border border-amber-200 p-4 mb-5">
            <p class="text-sm text-amber-800">
                Pastikan password baru disampaikan kepada pengguna secara aman.
                Password lama tidak dapat dilihat kembali.
            </p>
        </div>

        <form action="{{ route('admin.pengguna.reset-password', $user->id_user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-5">
                {{-- Password Baru --}}
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                        Password Baru <span class="text-red-500">*</span>
                    </label>

                    <input type="password" name="password" id="password"
                        required minlength="8"
                        autocomplete="new-password"
                        placeholder="Masukkan password baru"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-gray-500 mt-1">
                        Password minimal 8 karakter.
                    </p>
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                        Konfirmasi Password Baru <span class="text-red-500">*</span>
                    </label>

                    <input type="password" name="password_confirmation" id="password_confirmation"
                        required minlength="8"
                        autocomplete="new-password"
                        placeholder="Ulangi password baru"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                </div>
            </div>

            <div class="flex justify-end mt-8 pt-5 border-t border-gray-200">
                <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-amber-500 text-white text-sm font-medium hover:bg-amber-600">
                    Reset Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
