@extends('layouts.app')

@section('title', 'Tambah Kendaraan')

@section('content')
<div class="p-6">
    {{-- Header --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
            <a href="{{ route('admin.kendaraan.index') }}"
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

        <h1 class="text-2xl font-bold text-gray-800">Tambah Kendaraan</h1>
        <p class="text-sm text-gray-500 mt-1">
            Tambahkan data kendaraan ke dalam sistem.
        </p>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 max-w-3xl">
        <form action="{{ route('admin.kendaraan.store') }}" method="POST">
            @csrf

            <div class="space-y-5">
                {{-- Nama Kendaraan --}}
                <div>
                    <label for="nama_kendaraan" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Kendaraan <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="nama_kendaraan"
                        name="nama_kendaraan"
                        value="{{ old('nama_kendaraan') }}"
                        placeholder="Contoh: Honda Beat, Toyota Avanza"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required
                    >
                    @error('nama_kendaraan')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jenis Kendaraan --}}
                <div>
                    <label for="jenis_kendaraan" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis Kendaraan <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="jenis_kendaraan"
                        name="jenis_kendaraan"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        required
                    >
                        <option value="">Pilih jenis kendaraan</option>
                        <option value="Motor" {{ old('jenis_kendaraan') == 'Motor' ? 'selected' : '' }}>Motor</option>
                        <option value="Mobil" {{ old('jenis_kendaraan') == 'Mobil' ? 'selected' : '' }}>Mobil</option>
                        <option value="Lainnya" {{ old('jenis_kendaraan') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('jenis_kendaraan')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Jenis BBM --}}
                <div>
                    <label for="jenis_bbm" class="block text-sm font-medium text-gray-700 mb-2">
                        Jenis BBM
                    </label>
                    <select
                        id="jenis_bbm"
                        name="jenis_bbm"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Pilih jenis BBM (opsional)</option>
                        @foreach (['Pertalite', 'Pertamax', 'Pertamax Turbo', 'Solar', 'Dexlite', 'Pertamina Dex'] as $bbm)
                            <option value="{{ $bbm }}" {{ old('jenis_bbm') == $bbm ? 'selected' : '' }}>
                                {{ $bbm }}
                            </option>
                        @endforeach
                    </select>
                    @error('jenis_bbm')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Efisiensi --}}
                <div>
                    <label for="efisiensi_km_per_liter" class="block text-sm font-medium text-gray-700 mb-2">
                        Efisiensi Kendaraan
                    </label>
                    <div class="flex items-center gap-3">
                        <input
                            type="number"
                            id="efisiensi_km_per_liter"
                            name="efisiensi_km_per_liter"
                            value="{{ old('efisiensi_km_per_liter') }}"
                            placeholder="Contoh: 45"
                            min="0.01"
                            max="9999.99"
                            step="0.01"
                            class="flex-1 min-w-0 rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >
                        <span class="shrink-0 text-sm text-gray-500">
                            km/liter
                        </span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        Masukkan perkiraan jarak tempuh kendaraan per liter BBM.
                    </p>
                    @error('efisiensi_km_per_liter')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Sumber Efisiensi --}}
                <div>
                    <label for="sumber_efisiensi" class="block text-sm font-medium text-gray-700 mb-2">
                        Sumber Data Efisiensi
                    </label>
                    <textarea
                        id="sumber_efisiensi"
                        name="sumber_efisiensi"
                        rows="3"
                        placeholder="Contoh: Spesifikasi pabrikan atau referensi pengujian kendaraan"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >{{ old('sumber_efisiensi') }}</textarea>
                    @error('sumber_efisiensi')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end gap-3 mt-8 pt-5 border-t border-gray-200">
                <a
                    href="{{ route('admin.kendaraan.index') }}"
                    class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700"
                >
                    Simpan Kendaraan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
