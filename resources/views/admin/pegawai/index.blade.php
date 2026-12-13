@extends('layouts.app')

@section('content')
    <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Pegawai</h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola data pegawai Balai Pelatihan SDM Komdigi Banjarmasin.
            </p>
        </div>

        <a href="{{ route('admin.pegawai.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            + Tambah Pegawai
        </a>
    </div>

    @include('components.flash-message')

    <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Pegawai</p>
            <p class="mt-2 text-2xl font-bold text-gray-800">
                {{ $totalPegawai }}
            </p>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Pegawai Aktif</p>
            <p class="mt-2 text-2xl font-bold text-green-600">
                {{ $totalPegawaiAktif }}
            </p>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <form method="GET" action="{{ route('admin.pegawai.index') }}"
            class="mb-5 flex flex-col gap-3 sm:flex-row">

            <input type="text" name="search"
                value="{{ request('search') }}"
                placeholder="Cari nama atau NIP pegawai..."
                class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none">

            <select name="status"
                class="rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="Aktif" {{ request('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ request('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>

            <button type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Cari
            </button>

            <a href="{{ route('admin.pegawai.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2 text-center text-sm font-semibold text-gray-600 hover:bg-gray-50">
                Reset
            </a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[750px] text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-50 text-gray-600">
                    <tr>
                        <th class="px-4 py-3 font-semibold">No.</th>
                        <th class="px-4 py-3 font-semibold">Nama Pegawai</th>
                        <th class="px-4 py-3 font-semibold">NIP</th>
                        <th class="px-4 py-3 font-semibold">Jabatan</th>
                        <th class="px-4 py-3 font-semibold">Unit Kerja</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($pegawai as $index => $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-gray-600">
                                {{ $pegawai->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-3 font-medium text-gray-800">
                                {{ $item->nama }}
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ $item->nip ?? '—' }}
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ $item->jabatan ?? '—' }}
                            </td>

                            <td class="px-4 py-3 text-gray-600">
                                {{ $item->unit_kerja ?? '—' }}
                            </td>

                            <td class="px-4 py-3 whitespace-nowrap">
                            @if ($item->status_pegawai === 'Aktif')
                                <span class="inline-flex whitespace-nowrap rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex whitespace-nowrap rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                    {{ $item->status_pegawai }}
                                </span>
                            @endif
                            </td>

                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('admin.pegawai.show', $item->id_pegawai) }}"
                                        class="font-medium text-blue-600 hover:underline">
                                        Detail
                                    </a>

                                    <button type="button"
                                        onclick="bukaModalHapus('{{ $item->id_pegawai }}', @js($item->nama))"
                                        class="font-medium text-red-600 hover:underline">
                                        Hapus
                                    </button>

                                    <form id="form-hapus-{{ $item->id_pegawai }}"
                                        action="{{ route('admin.pegawai.destroy', $item->id_pegawai) }}"
                                        method="POST"
                                        class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center text-gray-500">
                                Belum ada data pegawai yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $pegawai->links() }}
        </div>
    </div>
</div>

<div id="modalHapus"
    class="fixed inset-0 z-[9999] hidden h-screen w-screen items-center justify-center bg-black/50 p-4">

    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-100">
            <svg xmlns="http://www.w3.org/2000/svg"
                class="h-7 w-7 text-red-600"
                fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v4m0 4h.01M10.29 3.86l-7.1 12.3A2 2 0 005 19h14a2 2 0 001.81-2.84l-7.1-12.3a2 2 0 00-3.42 0z" />
            </svg>
        </div>

        <div class="mt-4 text-center">
            <h2 class="text-xl font-bold text-gray-800">
                Hapus Data Pegawai?
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-500">
                Apakah kamu yakin ingin menghapus data pegawai
                <span id="namaPegawaiHapus" class="font-semibold text-gray-800"></span>?
                Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <div class="mt-7 flex justify-center gap-3">
            <button type="button"
                onclick="tutupModalHapus()"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                Batal
            </button>

            <button type="button"
                onclick="konfirmasiHapus()"
                class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                Ya, Hapus
            </button>
        </div>
    </div>
</div>

<script>
    let pegawaiYangDihapus = null;

    function bukaModalHapus(id, nama) {
        pegawaiYangDihapus = id;

        document.getElementById('namaPegawaiHapus').textContent = nama;

        const modal = document.getElementById('modalHapus');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalHapus() {
        const modal = document.getElementById('modalHapus');
        modal.classList.add('hidden');
        modal.classList.remove('flex');

        pegawaiYangDihapus = null;
    }

    function konfirmasiHapus() {
        if (pegawaiYangDihapus !== null) {
            document.getElementById(
                'form-hapus-' + pegawaiYangDihapus
            ).submit();
        }
    }
</script>
@endsection
