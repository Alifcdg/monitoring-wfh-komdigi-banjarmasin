@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')

<div class="space-y-8">

{{-- Header --}}
<section>
    <a
        href="{{ route('pegawai.profil.index') }}"
        class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-blue-700"
    >
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="m15 18-6-6 6-6"/>
        </svg>
        Kembali ke Profil
    </a>

    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
        Edit Profil
    </h1>

    <p class="mt-1 text-sm text-slate-500">
        Perbarui informasi alamat dan kendaraan Anda.
    </p>
</section>



        {{-- Notifikasi --}}
        @include('components.flash-message')

        {{-- Form Edit Profil --}}
        <form
            action="{{ route('pegawai.profil.update') }}"
            method="POST"
            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            @csrf
            @method('PUT')

            <div class="space-y-7">

                {{-- Informasi Identitas --}}
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">
                        Informasi Identitas
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Informasi berikut dikelola oleh Admin dan tidak dapat diubah.
                    </p>

                    <div class="mt-4 grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label class="text-sm font-medium text-slate-600">
                                Nama Lengkap
                            </label>
                            <input
                                type="text"
                                value="{{ $pegawai->nama }}"
                                disabled
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500"
                            >
                        </div>

                        <div>
                            <label class="text-sm font-medium text-slate-600">
                                NIP
                            </label>
                            <input
                                type="text"
                                value="{{ $pegawai->nip }}"
                                disabled
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500"
                            >
                        </div>

                        <div>
                            <label class="text-sm font-medium text-slate-600">
                                Jabatan
                            </label>
                            <input
                                type="text"
                                value="{{ $pegawai->jabatan }}"
                                disabled
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500"
                            >
                        </div>

                        <div>
                            <label class="text-sm font-medium text-slate-600">
                                Unit Kerja
                            </label>
                            <input
                                type="text"
                                value="{{ $pegawai->unit_kerja }}"
                                disabled
                                class="mt-2 w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-500"
                            >
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-100"></div>

                {{-- Alamat dan Jarak --}}
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">
                        Informasi Alamat
                    </h2>

                    <div class="mt-4 space-y-6">
                        <div>
                            <label
                                for="alamat_rumah"
                                class="text-sm font-medium text-slate-600"
                            >
                                Alamat Rumah
                            </label>

                            <textarea
                                id="alamat_rumah"
                                name="alamat_rumah"
                                rows="3"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                placeholder="Masukkan alamat rumah"
                            >{{ old('alamat_rumah', $pegawai->alamat_rumah) }}</textarea>

                            @error('alamat_rumah')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label
                                for="jarak_kantor_km"
                                class="text-sm font-medium text-slate-600"
                            >
                                Jarak Rumah ke Kantor (km)
                            </label>

                            <input
                                type="number"
                                id="jarak_kantor_km"
                                name="jarak_kantor_km"
                                min="0"
                                max="999999.99"
                                step="0.01"
                                value="{{ old('jarak_kantor_km', $pegawai->jarak_kantor_km) }}"
                                class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                                placeholder="Contoh: 5.50"
                            >

                            <p class="mt-1 text-xs text-slate-400">
                                Masukkan jarak satu arah dari rumah ke kantor.
                            </p>

                            @error('jarak_kantor_km')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-100"></div>

                {{-- Informasi Kendaraan --}}
                <div>
                    <h2 class="text-lg font-semibold text-slate-800">
                        Informasi Kendaraan
                    </h2>

                    <div class="mt-4">
                        <label
                            for="kendaraan_id"
                            class="text-sm font-medium text-slate-600"
                        >
                            Pilih Kendaraan
                        </label>

                        <select
                            id="kendaraan_id"
                            name="kendaraan_id"
                            class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-100"
                        >
                            <option value="">Tidak menggunakan kendaraan / belum ditentukan</option>

                            @foreach ($daftarKendaraan as $kendaraan)
                                <option
                                    value="{{ $kendaraan->id_kendaraan }}"
                                    @selected(old('kendaraan_id', $pegawai->kendaraan_id) == $kendaraan->id_kendaraan)
                                >
                                    {{ $kendaraan->nama_kendaraan }}
                                    ({{ $kendaraan->jenis_kendaraan }})
                                    - {{ $kendaraan->jenis_bbm ?: 'BBM belum ditentukan' }}
                                </option>
                            @endforeach
                        </select>

                        @error('kendaraan_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p class="mt-2 text-xs text-slate-400">
                            Pilih kendaraan yang sesuai dengan kendaraan yang digunakan sehari-hari.
                        </p>
                    </div>
                </div>

            </div>

            {{-- Tombol --}}
            <div class="mt-8 flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-6">
                <a
                    href="{{ route('pegawai.profil.index') }}"
                    class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
@endsection
