@extends('layouts.app')

@section('title', 'Edit Pengajuan WFH')

@section('content')

<div class="space-y-8">

    <!-- PAGE HEADING -->
    <section>
        <a
            href="{{ route('pegawai.pengajuan-wfh.index') }}"
            class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-blue-700"
        >
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="m15 18-6-6 6-6"/>
            </svg>
            Kembali ke Riwayat Pengajuan
        </a>

        <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            Edit Pengajuan WFH
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Perbarui informasi pengajuan WFH yang sudah kamu kirim.
        </p>
    </section>

    <!-- FORM CARD -->
    <section class="w-full max-w-3xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="font-semibold text-slate-900">
                Formulir Edit Pengajuan
            </h2>
            <p class="mt-1 text-xs text-slate-500">
                Pastikan perubahan periode WFH sudah sesuai.
            </p>
        </div>

        <form
            action="{{ route('pegawai.pengajuan-wfh.update', $pengajuan->id_pengajuan) }}"
            method="POST"
            class="space-y-7 p-6 sm:p-8"
        >
            @csrf
            @method('PUT')

            <!-- DATE RANGE -->
            <div class="grid gap-6 sm:grid-cols-2">

                <!-- TANGGAL MULAI -->
                <div>
                    <label for="tanggal_mulai" class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal Mulai
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="date"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('tanggal_mulai', $pengajuan->tanggal_mulai->format('Y-m-d')) }}"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('tanggal_mulai')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- TANGGAL SELESAI -->
                <div>
                    <label for="tanggal_selesai" class="mb-2 block text-sm font-semibold text-slate-700">
                        Tanggal Selesai
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="date"
                        id="tanggal_selesai"
                        name="tanggal_selesai"
                        min="{{ old('tanggal_mulai', $pengajuan->tanggal_mulai->format('Y-m-d')) }}"
                        value="{{ old('tanggal_selesai', $pengajuan->tanggal_selesai->format('Y-m-d')) }}"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('tanggal_selesai')
                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- KETERANGAN -->
            <div>
                <label for="keterangan" class="mb-2 block text-sm font-semibold text-slate-700">
                    Keterangan
                    <span class="font-normal text-slate-400">(Opsional)</span>
                </label>

                <textarea
                    id="keterangan"
                    name="keterangan"
                    rows="4"
                    placeholder="Tuliskan keterangan atau alasan pengajuan WFH..."
                    class="w-full resize-y rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >{{ old('keterangan', $pengajuan->keterangan) }}</textarea>

                @error('keterangan')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- INFORMATION -->
            <div class="rounded-xl border border-amber-100 bg-amber-50/70 p-4">
                <div class="flex gap-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" d="M12 11v5m0-8h.01"/>
                    </svg>

                    <div>
                        <p class="text-sm font-semibold text-amber-900">
                            Perhatian
                        </p>
                        <p class="mt-1 text-xs leading-5 text-amber-800">
                            Perubahan pengajuan akan tetap berstatus Menunggu dan perlu diverifikasi oleh Admin.
                        </p>
                    </div>
                </div>
            </div>

            <!-- BUTTONS -->
            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-5 sm:flex-row sm:justify-end">

                <a
                    href="{{ route('pegawai.pengajuan-wfh.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>
    </section>

    <!-- DATE VALIDATION SCRIPT -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tanggalMulai = document.getElementById('tanggal_mulai');
            const tanggalSelesai = document.getElementById('tanggal_selesai');

            tanggalMulai.addEventListener('change', function () {
                tanggalSelesai.min = this.value;

                if (tanggalSelesai.value && tanggalSelesai.value < this.value) {
                    tanggalSelesai.value = this.value;
                }
            });
        });
    </script>

    </div>

@endsection
