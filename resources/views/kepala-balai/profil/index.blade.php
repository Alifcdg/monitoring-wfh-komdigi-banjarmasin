
@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="space-y-8">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Profil Saya
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Informasi akun dan pengaturan keamanan Kepala Balai.
        </p>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Informasi Akun --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <h2 class="text-lg font-semibold text-slate-800">
            Informasi Akun
        </h2>

        <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

            <div>
                <p class="text-sm text-slate-500">Nama Pengguna</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $user->username }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Role Pengguna</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $user->role->nama_role ?? '—' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-slate-500">Status Akun</p>
                <div class="mt-2">
                    @if ($user->status_akun === 'Aktif')
                        <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                            Aktif
                        </span>
                    @else
                        <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                            {{ $user->status_akun }}
                        </span>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-sm text-slate-500">ID Pengguna</p>
                <p class="mt-1 font-medium text-slate-800">
                    {{ $user->id_user }}
                </p>
            </div>

        </div>
    </div>

    {{-- Ganti Password --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div>
            <h2 class="text-lg font-semibold text-slate-800">
                Ganti Password
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Perbarui password akun untuk menjaga keamanan akses.
            </p>
        </div>

        <form
            action="{{ route('kepala-balai.profil.password') }}"
            method="POST"
            class="mt-5 space-y-5"
        >
            @csrf
            @method('PUT')

            {{-- Password Lama --}}
            <div>
                <label for="password_lama"
                    class="mb-2 block text-sm font-medium text-slate-700">
                    Password Lama <span class="text-red-500">*</span>
                </label>

                <input
                    type="password"
                    name="password_lama"
                    id="password_lama"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan password lama"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                @error('password_lama')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Baru --}}
            <div>
                <label for="password"
                    class="mb-2 block text-sm font-medium text-slate-700">
                    Password Baru <span class="text-red-500">*</span>
                </label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Masukkan password baru"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror

                <p class="mt-1 text-xs text-slate-500">
                    Password baru minimal 8 karakter dan harus berbeda dari password lama.
                </p>
            </div>

            {{-- Konfirmasi Password Baru --}}
            <div>
                <label for="password_confirmation"
                    class="mb-2 block text-sm font-medium text-slate-700">
                    Konfirmasi Password Baru <span class="text-red-500">*</span>
                </label>

                <input
                    type="password"
                    name="password_confirmation"
                    id="password_confirmation"
                    required
                    minlength="8"
                    autocomplete="new-password"
                    placeholder="Ulangi password baru"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end border-t border-slate-200 pt-5">
                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Simpan Password
                </button>
            </div>

        </form>
    </div>

    {{-- Footer Halaman --}}
    <div class="border-t border-gray-200 pt-6 text-center">
        <p class="text-xs text-gray-400">
            © 2026 BLSDM Komdigi Banjarmasin
        </p>
    </div>

</div>
@endsection
