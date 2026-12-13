@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Pengguna</h1>
            <p class="mt-1 text-sm text-gray-500">
                Kelola akun pengguna dan hak akses sistem.
            </p>
        </div>

        <a href="{{ route('admin.pengguna.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            + Tambah Pengguna
        </a>
    </div>

    {{-- Notifikasi --}}
    @include('components.flash-message')

    {{-- Ringkasan --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Total Pengguna</p>
            <h2 class="mt-2 text-2xl font-bold text-gray-800">
                {{ $totalPengguna }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Admin</p>
            <h2 class="mt-2 text-2xl font-bold text-blue-600">
                {{ $totalAdmin }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Pegawai</p>
            <h2 class="mt-2 text-2xl font-bold text-green-600">
                {{ $totalPegawai }}
            </h2>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
            <p class="text-sm text-gray-500">Kepala Balai</p>
            <h2 class="mt-2 text-2xl font-bold text-purple-600">
                {{ $totalKepalaBalai }}
            </h2>
        </div>
    </div>

    {{-- Tabel Pengguna --}}
    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

        <div class="border-b border-gray-200 p-5">
            <h2 class="text-lg font-semibold text-gray-800">Daftar Pengguna</h2>
            <p class="mt-1 text-sm text-gray-500">
                Daftar seluruh akun yang terdaftar dalam sistem.
            </p>
        </div>

        {{-- Pencarian dan Filter --}}
        <form action="{{ route('admin.pengguna.index') }}" method="GET"
              class="grid grid-cols-1 gap-3 border-b border-gray-200 p-5 md:grid-cols-4">

            <div class="md:col-span-2">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari username, nama, atau NIP..."
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
            </div>

            <div>
                <select
                    name="role_id"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
                    <option value="">Semua Role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id_role }}"
                            {{ request('role_id') == $role->id_role ? 'selected' : '' }}>
                            {{ $role->nama_role }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <select
                    name="status_akun"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                >
                    <option value="">Semua Status</option>
                    <option value="Aktif" {{ request('status_akun') == 'Aktif' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="Tidak Aktif" {{ request('status_akun') == 'Tidak Aktif' ? 'selected' : '' }}>
                        Tidak Aktif
                    </option>
                </select>
            </div>

            <div class="flex gap-2 md:col-span-4">
                <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                    Cari / Filter
                </button>

                <a href="{{ route('admin.pengguna.index') }}"
                    class="rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">
                    Reset
                </a>
            </div>
        </form>

        {{-- Tabel --}}
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Pengguna</th>
                        <th class="px-5 py-4">NIP</th>
                        <th class="px-5 py-4">Role</th>
                        <th class="px-5 py-4">Status Akun</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-5 py-4 text-gray-500">
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="font-medium text-gray-800">
                                    {{ $user->pegawai->nama ?? '—' }}
                                </div>
                                <div class="mt-1 text-xs text-gray-500">
                                    {{ $user->username }}
                                </div>
                            </td>

                            <td class="px-5 py-4 text-gray-600">
                                {{ $user->pegawai->nip ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                {{ $user->role->nama_role ?? '—' }}
                            </td>

                            <td class="px-5 py-4">
                                @if ($user->status_akun === 'Aktif')
                                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                        Aktif
                                    </span>
                                @else
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                        {{ $user->status_akun }}
                                    </span>
                                @endif
                            </td>

                            {{-- Aksi --}}
                            <td class="px-5 py-4 text-center">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.pengguna.edit', $user->id_user) }}"
                                    class="inline-flex items-center rounded-lg bg-blue-50 px-3 py-2 text-xs font-medium text-blue-600 transition hover:bg-blue-100">
                                        Edit
                                    </a>

                                    {{-- Tombol Hapus hanya untuk akun selain akun yang sedang login --}}
                                    @if ($user->id_user != request()->user()->id_user)
                                        <button
                                            type="button"
                                            onclick="bukaModalHapus('{{ route('admin.pengguna.destroy', $user->id_user) }}', '{{ addslashes($user->pegawai->nama ?? $user->username) }}')"
                                            class="inline-flex items-center rounded-lg bg-red-50 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-100"
                                        >
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-gray-500">
                                Belum ada data pengguna yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($users->hasPages())
            <div class="border-t border-gray-200 p-5">
                {{ $users->links() }}
            </div>
        @endif

    </div>
</div>
{{-- Modal Konfirmasi Hapus --}}
<div
    id="modalHapus"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-gray-900/60 px-4"
    style="width: 100vw; height: 100vh;"
>
    <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">

        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-red-100">
            <svg class="h-7 w-7 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
        </div>

        <div class="mt-4 text-center">
            <h2 class="text-lg font-bold text-gray-800">
                Hapus Akun Pengguna?
            </h2>

            <p class="mt-2 text-sm leading-relaxed text-gray-500">
                Apakah kamu yakin ingin menghapus akun
                <span id="namaPenggunaHapus" class="font-semibold text-gray-700"></span>?
                Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <div class="mt-6 flex justify-center gap-3">
            <button
                type="button"
                onclick="tutupModalHapus()"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50"
            >
                Batal
            </button>

            <form id="formHapus" method="POST">
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-red-700"
                >
                    Ya, Hapus
                </button>
            </form>
        </div>

    </div>
</div>

<script>
    function bukaModalHapus(url, nama) {
        document.getElementById('formHapus').action = url;
        document.getElementById('namaPenggunaHapus').textContent = nama;

        const modal = document.getElementById('modalHapus');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModalHapus() {
        const modal = document.getElementById('modalHapus');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endsection
