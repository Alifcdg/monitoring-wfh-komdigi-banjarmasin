@extends('layouts.app')

@section('title', 'Monitoring Efisiensi')

@section('description', 'Monitoring hasil efisiensi pelaksanaan WFH pegawai.')

@section('content')

<div class="space-y-8">

    @php
        $formatAngka = function ($nilai, $desimal = 2) {
            return $nilai === null
                ? '—'
                : number_format((float) $nilai, $desimal, ',', '.');
        };

        $formatRupiah = function ($nilai) {
            return $nilai === null
                ? '—'
                : 'Rp ' . number_format((float) $nilai, 0, ',', '.');
        };

        $nilaiTersedia = function ($ringkasan, $jumlahData, $key) {
            return ($ringkasan[$jumlahData] ?? 0) > 0
                ? ($ringkasan[$key] ?? null)
                : null;
        };

        $totalWfhTerlaksana = $ringkasan['total_hari_wfh'] ?? 0;

        $totalPenghematanBbm = $nilaiTersedia(
            $ringkasan,
            'jumlah_data_bbm_valid',
            'total_penghematan_bbm_liter'
        );

        $totalPenguranganEmisi = $nilaiTersedia(
            $ringkasan,
            'jumlah_data_emisi_valid',
            'total_pengurangan_emisi_kg'
        );

        $totalPenghematanAir = $nilaiTersedia(
            $ringkasan,
            'jumlah_data_air_valid',
            'total_penghematan_air_liter'
        );

        $totalPenghematanListrik = $nilaiTersedia(
            $ringkasan,
            'jumlah_data_listrik_valid',
            'total_penghematan_listrik_kwh'
        );

        $totalPenghematanBiaya = ($ringkasan['jumlah_biaya_tidak_lengkap'] ?? 0) === 0
            ? ($ringkasan['total_penghematan_biaya_rupiah'] ?? null)
            : null;
    @endphp

    <!-- PAGE HEADING -->
    <section class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-blue-700">
                Monitoring Pegawai
            </p>

            <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                Monitoring Efisiensi
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Pantau hasil estimasi efisiensi dari pelaksanaan WFH Anda.
            </p>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white px-4 py-3">
            <p class="text-xs text-slate-500">Pegawai</p>
            <p class="mt-1 text-sm font-semibold text-slate-800">
                {{ $pegawai->nama }}
            </p>
        </div>
    </section>

    <!-- FILTER PERIODE -->
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">Filter Periode</h2>
            <p class="mt-1 text-sm text-slate-500">
                Tentukan rentang tanggal untuk melihat hasil efisiensi.
            </p>
        </div>

        <form action="{{ route('pegawai.monitoring-efisiensi.index') }}"
              method="GET"
              class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

            <div>
                <label for="tanggal_mulai" class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Mulai
                </label>

                <input type="date"
                       id="tanggal_mulai"
                       name="tanggal_mulai"
                       value="{{ $tanggalMulai }}"
                       required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>

            <div>
                <label for="tanggal_selesai" class="mb-2 block text-sm font-medium text-slate-700">
                    Tanggal Selesai
                </label>

                <input type="date"
                       id="tanggal_selesai"
                       name="tanggal_selesai"
                       value="{{ $tanggalSelesai }}"
                       required
                       class="w-full rounded-xl border border-slate-300 px-3 py-2.5 text-sm text-slate-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800">
                    Terapkan Filter
                </button>

                <a href="{{ route('pegawai.monitoring-efisiensi.index') }}"
                   class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    Reset
                </a>
            </div>
        </form>

        @if ($errors->any())
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif
    </section>

    <!-- SUMMARY -->
    <section>
        <div class="mb-4">
            <h2 class="text-base font-bold text-slate-800">
                Ringkasan Efisiensi
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Hasil estimasi dari {{ number_format($totalWfhTerlaksana, 0, ',', '.') }}
                hari WFH terlaksana pada periode yang dipilih.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

            <!-- BBM -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M3 21h14M8 7h4v5H8zM16 8h2l2 3v6a2 2 0 0 1-4 0v-4"/>
                    </svg>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">Penghematan BBM</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ $formatAngka($totalPenghematanBbm) }}
                    <span class="text-sm font-semibold text-slate-500">Liter</span>
                </p>
                <p class="mt-2 text-xs text-slate-400">
                    Estimasi BBM yang tidak digunakan untuk perjalanan ke kantor.
                </p>
            </div>

            <!-- EMISI -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-teal-50 text-teal-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 22c4-2 7-5.5 7-11a7 7 0 0 0-14 0c0 5.5 3 9 7 11z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18c0-4 1-7 4-10M12 14c-1-2-2-3-4-4"/>
                    </svg>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">Pengurangan Emisi CO₂</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ $formatAngka($totalPenguranganEmisi) }}
                    <span class="text-sm font-semibold text-slate-500">kg</span>
                </p>
                <p class="mt-2 text-xs text-slate-400">
                    Estimasi pengurangan emisi berdasarkan penghematan BBM.
                </p>
            </div>

            <!-- AIR -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c-3 4-6 7-6 11a6 6 0 0 0 12 0c0-4-3-7-6-11z"/>
                    </svg>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">Penghematan Air</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ $formatAngka($totalPenghematanAir) }}
                    <span class="text-sm font-semibold text-slate-500">Liter</span>
                </p>
                <p class="mt-2 text-xs text-slate-400">
                    Estimasi penghematan penggunaan air.
                </p>
            </div>

            <!-- LISTRIK -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-yellow-50 text-yellow-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m13 2-9 12h7l-1 8 10-12h-7l0-8z"/>
                    </svg>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">Penghematan Listrik</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ $formatAngka($totalPenghematanListrik) }}
                    <span class="text-sm font-semibold text-slate-500">kWh</span>
                </p>
                <p class="mt-2 text-xs text-slate-400">
                    Estimasi penghematan penggunaan listrik.
                </p>
            </div>

            <!-- BIAYA -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v20m5-15H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                    </svg>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">
                    Total Estimasi Penghematan Biaya
                </p>
                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ $formatRupiah($totalPenghematanBiaya) }}
                </p>
                <p class="mt-2 text-xs text-slate-400">
                    Berdasarkan jumlah dan tarif yang tersimpan pada snapshot.
                </p>
            </div>

            <!-- JUMLAH WFH -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path stroke-linecap="round" d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                </div>

                <p class="mt-5 text-sm font-medium text-slate-500">Total WFH Terlaksana</p>
                <p class="mt-1 text-3xl font-bold text-slate-900">
                    {{ number_format($totalWfhTerlaksana, 0, ',', '.') }}
                    <span class="text-sm font-semibold text-slate-500">Hari</span>
                </p>
                <p class="mt-2 text-xs text-slate-400">
                    Jumlah pelaksanaan WFH yang berhasil dikonfirmasi.
                </p>
            </div>

        </div>
    </section>


<!-- TREN EFISIENSI HARIAN -->
<section class="space-y-4">
    <div>
        <h2 class="text-lg font-bold text-slate-800">
            Tren Efisiensi Harian
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Perkembangan estimasi efisiensi berdasarkan tanggal WFH terlaksana.
        </p>
    </div>

    @if (count($trenHarian) > 0)
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            @foreach ([
                ['bbm', 'Penghematan BBM', 'Liter', '#d97706'],
                ['emisi', 'Pengurangan Emisi CO₂', 'Kg', '#0f766e'],
                ['air', 'Penghematan Air', 'Liter', '#0284c7'],
                ['listrik', 'Penghematan Listrik', 'kWh', '#ca8a04'],
            ] as $grafik)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-sm font-bold text-slate-700">
                        {{ $grafik[1] }}
                    </h3>
                    <div class="relative h-64">
                        <canvas id="harian{{ ucfirst($grafik[0]) }}"></canvas>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-xl bg-slate-50 py-12 text-center">
            <p class="text-sm font-medium text-slate-600">
                Belum ada data efisiensi harian.
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Data grafik akan muncul setelah terdapat pelaksanaan WFH.
            </p>
        </div>
    @endif
</section>

<!-- TREN EFISIENSI MINGGUAN -->
<section class="space-y-4">
    <div>
        <h2 class="text-lg font-bold text-slate-800">
            Tren Efisiensi Mingguan
        </h2>
        <p class="mt-1 text-sm text-slate-500">
            Perbandingan estimasi efisiensi berdasarkan minggu dalam bulan.
        </p>
    </div>

    @if (count($trenMingguan) > 0)
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            @foreach ([
                ['bbm', 'Penghematan BBM', 'Liter', '#d97706'],
                ['emisi', 'Pengurangan Emisi CO₂', 'Kg', '#0f766e'],
                ['air', 'Penghematan Air', 'Liter', '#0284c7'],
                ['listrik', 'Penghematan Listrik', 'kWh', '#ca8a04'],
            ] as $grafik)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-sm font-bold text-slate-700">
                        {{ $grafik[1] }}
                    </h3>
                    <div class="relative h-64">
                        <canvas id="mingguan{{ ucfirst($grafik[0]) }}"></canvas>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="rounded-xl bg-slate-50 py-12 text-center">
            <p class="text-sm font-medium text-slate-600">
                Belum ada data efisiensi mingguan.
            </p>
            <p class="mt-1 text-xs text-slate-400">
                Data grafik akan muncul setelah terdapat pelaksanaan WFH.
            </p>
        </div>
    @endif
</section>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const trenHarian = @json($trenHarian);
    const trenMingguan = @json($trenMingguan);

    const konfigurasiGrafik = [
        {
            key: 'bbm_liter',
            suffix: 'Liter',
            color: '#d97706'
        },
        {
            key: 'emisi_kg',
            suffix: 'Kg',
            color: '#0f766e'
        },
        {
            key: 'air_liter',
            suffix: 'Liter',
            color: '#0284c7'
        },
        {
            key: 'listrik_kwh',
            suffix: 'kWh',
            color: '#ca8a04'
        }
    ];

    function buatGrafik(canvasId, data, konfigurasi) {
        const canvas = document.getElementById(canvasId);

        if (!canvas || !data.length) {
            return;
        }

        new Chart(canvas, {
            type: 'line',

            data: {
                labels: data.map(item => item.label),

                datasets: [{
                    label: konfigurasi.suffix,
                    data: data.map(item => item[konfigurasi.key]),
                    borderColor: konfigurasi.color,
                    backgroundColor: konfigurasi.color,
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.3,
                    spanGaps: false
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                const value = context.parsed.y;

                                return value === null
                                    ? 'Data belum tersedia'
                                    : value + ' ' + konfigurasi.suffix;
                            },

                            footer: function (items) {
                                const index = items[0].dataIndex;

                                return 'WFH terlaksana: ' +
                                    data[index].jumlah_hari_wfh + ' hari';
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: konfigurasi.suffix
                        }
                    },

                    x: {
                        ticks: {
                            maxRotation: 45,
                            minRotation: 0
                        }
                    }
                }
            }
        });
    }

    konfigurasiGrafik.forEach(function (konfigurasi) {
        const nama = konfigurasi.key === 'bbm_liter' ? 'Bbm'
            : konfigurasi.key === 'emisi_kg' ? 'Emisi'
            : konfigurasi.key === 'air_liter' ? 'Air'
            : 'Listrik';

        buatGrafik('harian' + nama, trenHarian, konfigurasi);
        buatGrafik('mingguan' + nama, trenMingguan, konfigurasi);
    });
});
</script>
@endpush

