@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')

<div class="space-y-8">

        {{-- Header --}}

<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Profil Saya
        </h1>
        <p class="mt-1 text-sm text-slate-500">
            Informasi akun dan data pribadi pegawai.
        </p>
    </div>

    <a
        href="{{ route('pegawai.profil.edit') }}"
        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
    >
        <svg
            class="h-4 w-4"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
        >
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M12 20h9"/>
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
        </svg>
        Edit Profil
    </a>
</div>

{{-- Notifikasi --}}
@include('components.flash-message')

        {{-- Informasi Pribadi --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-800">
                Informasi Pribadi
            </h2>

            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                <div>
                    <p class="text-sm text-slate-500">Nama Lengkap</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pegawai->nama }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">NIP</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pegawai->nip ?: '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Jabatan</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pegawai->jabatan ?: '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Unit Kerja</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pegawai->unit_kerja ?: '—' }}
                    </p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-sm text-slate-500">Alamat Rumah</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pegawai->alamat_rumah ?: '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Jarak Rumah ke Kantor</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pegawai->jarak_kantor_km !== null
                            ? number_format($pegawai->jarak_kantor_km, 2, ',', '.') . ' km'
                            : '—' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-500">Status Pegawai</p>
                    <p class="mt-1 font-medium text-slate-800">
                        {{ $pegawai->status_pegawai ?: '—' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Informasi Kendaraan --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-slate-800">
                Informasi Kendaraan
            </h2>

            @if ($pegawai->kendaraan)
                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                    <div>
                        <p class="text-sm text-slate-500">Nama Kendaraan</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $pegawai->kendaraan->nama_kendaraan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Jenis Kendaraan</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $pegawai->kendaraan->jenis_kendaraan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Jenis BBM</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $pegawai->kendaraan->jenis_bbm }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Efisiensi Kendaraan</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $pegawai->kendaraan->efisiensi_km_per_liter !== null
                                ? number_format($pegawai->kendaraan->efisiensi_km_per_liter, 2, ',', '.') . ' km/liter'
                                : '—' }}
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <p class="text-sm text-slate-500">Sumber Data Efisiensi</p>
                        <p class="mt-1 font-medium text-slate-800">
                            {{ $pegawai->kendaraan->sumber_efisiensi ?: '—' }}
                        </p>
                    </div>
                </div>
            @else
                <p class="mt-4 text-sm text-slate-500">
                    Belum ada informasi kendaraan yang terhubung dengan data pegawai.
                </p>
            @endif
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
                action="{{ route('pegawai.profil.password') }}"
                method="POST"
                class="mt-5 space-y-6"
            >
                @csrf
                @method('PUT')

                {{-- Password Lama --}}
                <div>
                    <label for="current_password" class="mb-2 block text-sm font-medium text-slate-700">
                        Password Lama <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="password"
                        name="current_password"
                        id="current_password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan password lama"
                        class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('current_password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Baru --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-700">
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
                    <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-700">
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

    </div>
@endsection
