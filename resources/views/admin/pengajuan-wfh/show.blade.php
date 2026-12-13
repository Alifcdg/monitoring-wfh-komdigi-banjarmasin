@extends('layouts.app')

@section('title', 'Detail Pengajuan WFH')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Detail Pengajuan WFH</h1>
            <p class="mt-1 text-sm text-gray-500">
                Informasi lengkap pengajuan WFH pegawai.
            </p>
        </div>

        <a href="{{ route('admin.pengajuan-wfh.index') }}"
           class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">
            Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Status Pengajuan --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-500">Status Pengajuan</p>

                @if ($pengajuan->status === 'Menunggu')
                    <span class="mt-2 inline-flex rounded-full bg-yellow-100 px-3 py-1 text-sm font-medium text-yellow-700">
                        Menunggu Verifikasi
                    </span>
                @elseif ($pengajuan->status === 'Disetujui')
                    <span class="mt-2 inline-flex rounded-full bg-green-100 px-3 py-1 text-sm font-medium text-green-700">
                        Disetujui
                    </span>
                @elseif ($pengajuan->status === 'Ditolak')
                    <span class="mt-2 inline-flex rounded-full bg-red-100 px-3 py-1 text-sm font-medium text-red-700">
                        Ditolak
                    </span>
                @else
                    <span class="mt-2 inline-flex rounded-full bg-gray-100 px-3 py-1 text-sm font-medium text-gray-600">
                        {{ $pengajuan->status }}
                    </span>
                @endif
            </div>

            <div class="text-sm text-gray-500">
                Diajukan pada:
                <span class="font-medium text-gray-700">
                    {{ $pengajuan->created_at?->format('d M Y, H:i') ?? '-' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Informasi Pegawai --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-5 font-semibold text-gray-800">Informasi Pegawai</h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Nama Pegawai</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai->nama ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">NIP</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai->nip ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jabatan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai->jabatan ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Unit Kerja</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai->unit_kerja ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Alamat Rumah</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai->alamat_rumah ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jarak ke Kantor</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai->jarak_kantor_km !== null
                        ? $pengajuan->pegawai->jarak_kantor_km . ' km'
                        : '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Informasi Pengajuan --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-5 font-semibold text-gray-800">Informasi Pengajuan</h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Tanggal Mulai</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->tanggal_mulai?->format('d M Y') ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Tanggal Selesai</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->tanggal_selesai?->format('d M Y') ?? '-' }}
                </p>
            </div>

            <div class="sm:col-span-2">
                <p class="text-sm text-gray-500">Keterangan</p>
                <p class="mt-1 whitespace-pre-line text-gray-800">
                    {{ $pengajuan->keterangan ?: '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Informasi Kendaraan --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-5 font-semibold text-gray-800">Informasi Kendaraan Pegawai</h2>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">Kendaraan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai?->kendaraan?->nama_kendaraan ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jenis Kendaraan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai?->kendaraan?->jenis_kendaraan ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Jenis BBM</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai?->kendaraan?->jenis_bbm ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Efisiensi Kendaraan</p>
                <p class="mt-1 font-medium text-gray-800">
                    {{ $pengajuan->pegawai?->kendaraan?->efisiensi_km_per_liter !== null
                        ? $pengajuan->pegawai->kendaraan->efisiensi_km_per_liter . ' km/liter'
                        : '-' }}
                </p>
            </div>
        </div>
    </div>

    {{-- Riwayat Verifikasi --}}
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="mb-5 font-semibold text-gray-800">Riwayat Verifikasi</h2>

        @forelse ($pengajuan->verifikasiWfhs as $verifikasi)
            <div class="border-b border-gray-100 py-4 last:border-0">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <p class="font-medium text-gray-800">
                        {{ $verifikasi->user->username ?? 'Admin' }}
                    </p>

                    <p class="text-xs text-gray-500">
                        {{ $verifikasi->tanggal_verifikasi?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <p class="mt-2 text-sm text-gray-600">
                    Status:
                    <span class="font-medium">{{ $verifikasi->status_verifikasi }}</span>
                </p>

                <p class="mt-1 text-sm text-gray-600">
                    Catatan: {{ $verifikasi->catatan ?: '-' }}
                </p>
            </div>
        @empty
            <p class="text-sm text-gray-500">
                Belum ada riwayat verifikasi untuk pengajuan ini.
            </p>
        @endforelse
    </div>


{{-- Form Verifikasi Admin --}}
@if ($pengajuan->status === 'Menunggu')
    <div class="rounded-xl border border-blue-100 bg-white p-5 shadow-sm">
        <h2 class="font-semibold text-gray-800">Verifikasi Pengajuan</h2>
        <p class="mt-1 text-sm text-gray-500">
            Periksa informasi pengajuan sebelum menentukan keputusan.
        </p>

        <form
            action="{{ route('admin.pengajuan-wfh.verifikasi', $pengajuan->id_pengajuan) }}"
            method="POST"
            class="mt-5 space-y-5"
        >
            @csrf

            <div>
                <label for="status_verifikasi" class="mb-2 block text-sm font-medium text-gray-700">
                    Keputusan Verifikasi
                </label>

                <select
                    name="status_verifikasi"
                    id="status_verifikasi"
                    required
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"
                >
                    <option value="">Pilih keputusan</option>
                    <option value="Disetujui" {{ old('status_verifikasi') == 'Disetujui' ? 'selected' : '' }}>
                        Setujui Pengajuan
                    </option>
                    <option value="Ditolak" {{ old('status_verifikasi') == 'Ditolak' ? 'selected' : '' }}>
                        Tolak Pengajuan
                    </option>
                </select>

                @error('status_verifikasi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="catatan" class="mb-2 block text-sm font-medium text-gray-700">
                    Catatan Admin <span class="font-normal text-gray-400">(Opsional)</span>
                </label>

                <textarea
                    name="catatan"
                    id="catatan"
                    rows="3"
                    maxlength="1000"
                    placeholder="Tambahkan catatan jika diperlukan..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none"
                >{{ old('catatan') }}</textarea>

                @error('catatan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a
                    href="{{ route('admin.pengajuan-wfh.index') }}"
                    class="rounded-lg border border-gray-300 px-5 py-2.5 text-center text-sm font-medium text-gray-600 hover:bg-gray-50"
                >
                    Kembali
                </a>

                <button
                    type="button"
                    onclick="bukaModalVerifikasi()"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700"
                >
                    Simpan Verifikasi
                </button>
            </div>
        </form>
    </div>
@else
    <div class="rounded-xl border border-gray-200 bg-gray-50 p-5">
        <p class="text-sm font-medium text-gray-700">
            Pengajuan ini sudah diverifikasi dan tidak dapat diproses kembali.
        </p>
    </div>
@endif

</div>

{{-- Modal Konfirmasi Verifikasi --}}
<div
    id="modalVerifikasi"
    class="fixed inset-0 z-[9999] hidden h-screen w-screen items-center justify-center bg-black/50 p-4"
>
    <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">

        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-blue-100">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-6 w-6 text-blue-600"
                 fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M8 7V3m8 4V3M5 11h14M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
            </svg>
        </div>

        <h2 class="text-lg font-semibold text-gray-800">
            Konfirmasi Verifikasi
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            Apakah kamu yakin ingin menyimpan keputusan verifikasi pengajuan WFH ini?
        </p>

        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            <button
                type="button"
                onclick="tutupModalVerifikasi()"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50"
            >
                Batal
            </button>

            <button
                type="button"
                onclick="kirimVerifikasi()"
                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
            >
                Ya, Simpan Verifikasi
            </button>
        </div>
    </div>
</div>

<script>
    function bukaModalVerifikasi() {
        const status = document.getElementById('status_verifikasi').value;

        if (!status) {
            document.getElementById('status_verifikasi').focus();
            return;
        }

        const modal = document.getElementById('modalVerifikasi');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalVerifikasi() {
        const modal = document.getElementById('modalVerifikasi');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function kirimVerifikasi() {
        const form = document.querySelector(
            'form[action*="/verifikasi"]'
        );

        form.submit();
    }
</script>

@endsection
