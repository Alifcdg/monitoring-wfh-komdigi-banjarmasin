<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Dashboard publik monitoring pelaksanaan dan efisiensi WFH BLSDM Komdigi Banjarmasin.">
    <title>Monitoring WFH | BLSDM Komdigi Banjarmasin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-800 antialiased">

@php
    $ringkasan = $ringkasan ?? [];
    $trenEfisiensi = $trenEfisiensi ?? [];
    $periodeLabel = $periodeLabel ?? 'Periode berjalan';

    $angka = static fn ($value, $digits = 0) => $value === null
        ? '—'
        : number_format((float) $value, $digits, ',', '.');

    $rupiah = static fn ($value) => $value === null
        ? '—'
        : 'Rp ' . number_format((float) $value, 0, ',', '.');

        $totalHariWfh = (int) ($ringkasan['total_hari_wfh'] ?? 0);

    $nilaiTersedia = static function ($key) use ($ringkasan, $totalHariWfh) {
        $jumlahTidakLengkap = (int) ($ringkasan[$key] ?? 0);

        return $totalHariWfh > $jumlahTidakLengkap;
    };

    $cards = [
        [
            'title' => 'Penghematan BBM',
            'value' => $nilaiTersedia('jumlah_data_bbm_tidak_lengkap')
                ? ($ringkasan['total_penghematan_bbm_liter'] ?? null)
                : null,
            'unit' => 'liter',
            'digits' => 3,
            'description' => 'Estimasi BBM yang tidak digunakan untuk perjalanan ke kantor.',
            'tone' => 'amber',
            'icon' => 'fuel',
        ],
        [
            'title' => 'Penghematan Air',
            'value' => $nilaiTersedia('jumlah_data_air_tidak_lengkap')
                ? ($ringkasan['total_penghematan_air_liter'] ?? null)
                : null,
            'unit' => 'liter',
            'digits' => 2,
            'description' => 'Estimasi pengurangan pemakaian air di kantor saat WFH.',
            'tone' => 'cyan',
            'icon' => 'water',
        ],
        [
            'title' => 'Penghematan Listrik',
            'value' => $nilaiTersedia('jumlah_data_listrik_tidak_lengkap')
                ? ($ringkasan['total_penghematan_listrik_kwh'] ?? null)
                : null,
            'unit' => 'kWh',
            'digits' => 2,
            'description' => 'Estimasi listrik kantor yang tidak digunakan saat WFH.',
            'tone' => 'violet',
            'icon' => 'electric',
        ],
        [
            'title' => 'Pengurangan Emisi',
            'value' => $nilaiTersedia('jumlah_data_emisi_tidak_lengkap')
                ? ($ringkasan['total_pengurangan_emisi_kg'] ?? null)
                : null,
            'unit' => 'kg CO₂',
            'digits' => 3,
            'description' => 'Estimasi pengurangan emisi berdasarkan BBM yang dihemat.',
            'tone' => 'green',
            'icon' => 'leaf',
        ],
        [
            'title' => 'Penghematan Biaya',
            'value' => $totalHariWfh > 0 &&
                (int) ($ringkasan['jumlah_biaya_tidak_lengkap'] ?? 0) <
                ($totalHariWfh * 3)
                    ? ($ringkasan['total_penghematan_biaya_rupiah'] ?? null)
                    : null,
            'unit' => 'rupiah',
            'digits' => 0,
            'description' => 'Estimasi biaya BBM, air, dan listrik yang dihemat.',
            'tone' => 'rose',
            'icon' => 'money',
        ],
        [
            'title' => 'Hari WFH Terlaksana',
            'value' => $ringkasan['total_hari_wfh'] ?? 0,
            'unit' => 'hari',
            'digits' => 0,
            'description' => 'Jumlah hari WFH yang telah dikonfirmasi pegawai.',
            'tone' => 'blue',
            'icon' => 'calendar',
        ],
        [
            'title' => 'Kepatuhan WFH',
            'value' => $ringkasan['persentase_kepatuhan_wfh'] ?? 0,
            'unit' => '%',
            'digits' => 1,
            'description' => 'Persentase jadwal WFH yang telah terlaksana.',
            'tone' => 'green',
            'icon' => 'check',
        ],
    ];

    $toneClasses = [
        'blue' => ['icon' => 'bg-blue-100 text-blue-700', 'value' => 'text-blue-700'],
        'amber' => ['icon' => 'bg-amber-100 text-amber-700', 'value' => 'text-amber-700'],
        'green' => ['icon' => 'bg-emerald-100 text-emerald-700', 'value' => 'text-emerald-700'],
        'cyan' => ['icon' => 'bg-cyan-100 text-cyan-700', 'value' => 'text-cyan-700'],
        'violet' => ['icon' => 'bg-violet-100 text-violet-700', 'value' => 'text-violet-700'],
        'rose' => ['icon' => 'bg-rose-100 text-rose-700', 'value' => 'text-rose-700'],
    ];

    $indikatorTren = [
        [
            'key' => 'bbm_liter',
            'title' => 'BBM dihemat',
            'unit' => 'liter',
            'digits' => 3,
            'color' => 'bg-blue-600',
            'text' => 'text-blue-700',
            'format' => 'angka',
        ],
        [
            'key' => 'air_liter',
            'title' => 'Air dihemat',
            'unit' => 'liter',
            'digits' => 2,
            'color' => 'bg-cyan-500',
            'text' => 'text-cyan-700',
            'format' => 'angka',
        ],
        [
            'key' => 'listrik_kwh',
            'title' => 'Listrik dihemat',
            'unit' => 'kWh',
            'digits' => 2,
            'color' => 'bg-violet-500',
            'text' => 'text-violet-700',
            'format' => 'angka',
        ],
        [
            'key' => 'emisi_kg',
            'title' => 'Emisi berkurang',
            'unit' => 'kg CO₂',
            'digits' => 3,
            'color' => 'bg-emerald-500',
            'text' => 'text-emerald-700',
            'format' => 'angka',
        ],
        [
            'key' => 'biaya_rupiah',
            'title' => 'Biaya dihemat',
            'unit' => 'rupiah',
            'digits' => 0,
            'color' => 'bg-rose-500',
            'text' => 'text-rose-700',
            'format' => 'rupiah',
        ],
    ];
@endphp

<!-- HEADER -->
<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-4 sm:px-8">
        <a href="{{ url('/guest') }}" class="flex min-w-0 items-center gap-3" aria-label="Beranda Monitoring WFH">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-700 text-white shadow-sm shadow-blue-200">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h1m4 0h1M9 11h1m4 0h1m-5 10v-5a2 2 0 0 1 2-2h0a2 2 0 0 1 2 2v5"/>
                </svg>
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-bold text-slate-900 sm:text-base">BLSDM Komdigi Banjarmasin</p>
                <p class="mt-0.5 text-xs text-slate-500">Monitoring Pelaksanaan WFH</p>
            </div>
        </a>

        <a href="{{ url('/login') }}" class="inline-flex shrink-0 items-center gap-2 rounded-lg bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5m5 5H3"/>
            </svg>
            Masuk
        </a>
    </div>
</header>

<main class="mx-auto max-w-7xl space-y-8 px-5 py-8 sm:px-8 sm:py-10">

    <!-- HERO -->
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-800 via-blue-700 to-indigo-800 px-6 py-8 text-white shadow-lg shadow-blue-900/10 sm:px-9 sm:py-10">
        <div class="pointer-events-none absolute -right-16 -top-24 h-72 w-72 rounded-full border-[38px] border-white/5"></div>
        <div class="pointer-events-none absolute -bottom-28 right-44 h-64 w-64 rounded-full bg-cyan-300/10 blur-2xl"></div>

        <div class="relative max-w-3xl">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-blue-50">
                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                Dashboard informasi publik
            </span>

            <h1 class="mt-5 text-3xl font-bold tracking-tight sm:text-4xl">
                Pantau pelaksanaan WFH dengan lebih mudah.
            </h1>

            <p class="mt-4 max-w-2xl text-sm leading-7 text-blue-100 sm:text-base">
                Menyajikan ringkasan pelaksanaan Work From Home (WFH) serta estimasi efisiensi penggunaan BBM, air, listrik, biaya operasional, dan pengurangan emisi.
            </p>
        </div>

        <div class="relative mt-7 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-white/15 pt-5 text-xs text-blue-100">
            <span class="inline-flex items-center gap-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"/>
                    <path stroke-linecap="round" d="M12 7v5l3 2"/>
                </svg>
                Periode: {{ $periodeLabel }}
            </span>

            <span class="inline-flex items-center gap-2">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                </svg>
                Data berdasarkan WFH yang telah dikonfirmasi
            </span>
        </div>
    </section>

    <!-- FILTER PERIODE -->
    <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="period-filter-heading">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-blue-700">Filter dashboard</p>
                <h2 id="period-filter-heading" class="mt-1 text-lg font-bold text-slate-900">Pilih Periode Pemantauan</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Tentukan minggu atau bulan yang ingin dilihat. Ringkasan dan grafik akan menyesuaikan pilihan.
                </p>
            </div>

            <form method="GET" action="{{ url('/guest') }}" class="grid w-full gap-3 sm:grid-cols-2 lg:max-w-2xl lg:grid-cols-[150px_minmax(180px,1fr)_auto] lg:items-end">
                <div>
                    <label for="periode" class="mb-1.5 block text-xs font-semibold text-slate-600">Jenis Periode</label>
                    <select id="periode" name="periode" class="w-full rounded-lg border-slate-300 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                        <option value="mingguan" @selected($periode === 'mingguan')>Mingguan</option>
                        <option value="bulanan" @selected($periode === 'bulanan')>Bulanan</option>
                    </select>
                </div>

                <div id="filter-mingguan">
                    <label for="tanggal_minggu" class="mb-1.5 block text-xs font-semibold text-slate-600">Pilih Tanggal</label>
                    <input type="date" id="tanggal_minggu" name="tanggal_minggu" value="{{ $tanggalMinggu }}" class="w-full rounded-lg border-slate-300 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <div id="filter-bulanan">
                    <label for="bulan" class="mb-1.5 block text-xs font-semibold text-slate-600">Pilih Bulan</label>
                    <input type="month" id="bulan" name="bulan" value="{{ $bulanTerpilih }}" class="w-full rounded-lg border-slate-300 py-2.5 text-sm focus:border-blue-500 focus:ring-blue-500">
                </div>

                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-blue-700 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    Tampilkan
                </button>
            </form>
        </div>
    </section>

    <!-- SUMMARY CARDS -->
    <section class="space-y-4" aria-labelledby="summary-heading">
        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-blue-700">Ringkasan data</p>
                <h2 id="summary-heading" class="mt-1 text-xl font-bold tracking-tight text-slate-900">Gambaran WFH</h2>
                <p class="mt-1 text-sm text-slate-500">Informasi utama pelaksanaan dan efisiensi WFH.</p>
            </div>

            <span class="w-fit rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-500">
                {{ $periodeLabel }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6">
            @foreach ($cards as $card)
                <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md
                    @if ($loop->index < 3) lg:col-span-2 @else lg:col-span-3 @endif">

                    <div class="flex items-center justify-between gap-3">
                        <p class="text-sm font-semibold text-slate-600">{{ $card['title'] }}</p>

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $toneClasses[$card['tone']]['icon'] }}">
                            @if ($card['icon'] === 'calendar')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="3" y="5" width="18" height="16" rx="2"/>
                                    <path stroke-linecap="round" d="M16 3v4M8 3v4M3 10h18"/>
                                </svg>
                            @elseif ($card['icon'] === 'fuel')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 21V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v16M3 21h14M7 7h6v5H7zM16 9h2l2 2v6a2 2 0 0 1-4 0v-3"/>
                                </svg>
                            @elseif ($card['icon'] === 'water')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3s7 7.2 7 12a7 7 0 0 1-14 0c0-4.8 7-12 7-12Z"/>
                                </svg>
                            @elseif ($card['icon'] === 'electric')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m13 2-9 12h7l-1 8 10-13h-7l0-7Z"/>
                                </svg>
                            @elseif ($card['icon'] === 'leaf')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 4c-8 0-14 3-14 10a6 6 0 0 0 6 6c7 0 8-8 8-16ZM4 21c2-5 6-8 11-11"/>
                                </svg>
                            @elseif ($card['icon'] === 'money')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <rect x="2" y="6" width="20" height="13" rx="2"/>
                                    <circle cx="12" cy="12.5" r="3"/>
                                    <path stroke-linecap="round" d="M6 10h.01M18 15h.01"/>
                                </svg>
                            @elseif ($card['icon'] === 'check')
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6"/>
                                </svg>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-baseline gap-2">
                        <span class="text-3xl font-bold tracking-tight {{ $toneClasses[$card['tone']]['value'] }}">
                            {{ $angka($card['value'], $card['digits']) }}
                        </span>
                        <span class="text-xs font-medium text-slate-500">{{ $card['unit'] }}</span>
                    </div>

                    <p class="mt-3 text-xs leading-5 text-slate-500">{{ $card['description'] }}</p>
                </article>
            @endforeach
        </div>

        <p class="text-xs leading-5 text-slate-500">
            Nilai penghematan dan pengurangan emisi merupakan estimasi berdasarkan data serta parameter perhitungan yang digunakan, bukan hasil pengukuran langsung.
        </p>
    </section>

    <!-- TREND AND INFORMATION -->
    <section class="grid gap-5 lg:grid-cols-[minmax(0,1.7fr)_minmax(260px,0.8fr)]">

        <!-- TREND -->
        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6" aria-labelledby="trend-heading">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-blue-700">Perkembangan efisiensi</p>
                <h2 id="trend-heading" class="mt-1 text-xl font-bold text-slate-900">Tren efisiensi WFH</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Perkembangan efisiensi berdasarkan periode yang dipilih.
                </p>
            </div>

            @if (count($trenEfisiensi) > 0)
                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    @foreach ($indikatorTren as $indikator)
                        @php
                            $nilaiMaksimum = max(
                                0,
                                (float) collect($trenEfisiensi)->max(
                                    fn ($item) => (float) ($item[$indikator['key']] ?? 0)
                                )
                            );
                        @endphp

                        <div class="rounded-xl border border-slate-200 p-4">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-sm font-semibold text-slate-700">{{ $indikator['title'] }}</p>
                                    <p class="mt-1 text-xs text-slate-500">Satuan: {{ $indikator['unit'] }}</p>
                                </div>
                                <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                    {{ count($trenEfisiensi) }} titik
                                </span>
                            </div>

                            <div class="mt-4 space-y-3">
                                @foreach ($trenEfisiensi as $item)
                                    @php
                                        $nilaiMentah = $item[$indikator['key']] ?? null;
                                        $nilai = $nilaiMentah !== null ? (float) $nilaiMentah : null;
                                        $lebar = $nilai !== null && $nilaiMaksimum > 0
                                            ? ($nilai / $nilaiMaksimum) * 100
                                            : 0;
                                    @endphp

                                    <div>
                                        <div class="mb-1 flex items-center justify-between gap-3 text-xs">
                                            <span class="truncate font-medium text-slate-600">{{ $item['label'] ?? '—' }}</span>
                                            <span class="shrink-0 font-semibold {{ $indikator['text'] }}">
                                                @if ($nilai === null)
                                                    —
                                                @elseif ($indikator['format'] === 'rupiah')
                                                    {{ $rupiah($nilai) }}
                                                @else
                                                    {{ $angka($nilai, $indikator['digits']) }}
                                                @endif
                                            </span>
                                        </div>

                                        <div class="h-2 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full {{ $indikator['color'] }}" style="width: {{ min(100, max(0, $lebar)) }}%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- TREND TABLE -->
                <div class="mt-6">
                    <h3 class="mb-3 text-sm font-bold text-slate-800">Rincian tren per periode</h3>

                    <div class="overflow-x-auto rounded-xl border border-slate-200">
                        <table class="min-w-[760px] w-full text-left text-xs">
                            <thead class="bg-slate-50 text-slate-500">
                                <tr>
                                    <th class="px-3 py-3 font-semibold">Periode</th>
                                    <th class="px-3 py-3 font-semibold">Hari WFH</th>
                                    <th class="px-3 py-3 font-semibold">BBM</th>
                                    <th class="px-3 py-3 font-semibold">Air</th>
                                    <th class="px-3 py-3 font-semibold">Listrik</th>
                                    <th class="px-3 py-3 font-semibold">Emisi</th>
                                    <th class="px-3 py-3 font-semibold">Biaya</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 text-slate-700">
                                @foreach ($trenEfisiensi as $item)
                                    <tr class="hover:bg-slate-50">
                                        <td class="whitespace-nowrap px-3 py-3 font-medium">{{ $item['label'] ?? '—' }}</td>
                                        <td class="px-3 py-3">{{ $angka($item['jumlah_hari_wfh'] ?? 0) }}</td>
                                        <td class="px-3 py-3">{{ $angka($item['bbm_liter'] ?? null, 3) }} L</td>
                                        <td class="px-3 py-3">{{ $angka($item['air_liter'] ?? null, 2) }} L</td>
                                        <td class="px-3 py-3">{{ $angka($item['listrik_kwh'] ?? null, 2) }} kWh</td>
                                        <td class="px-3 py-3">{{ $angka($item['emisi_kg'] ?? null, 3) }} kg</td>
                                        <td class="whitespace-nowrap px-3 py-3">{{ $rupiah($item['biaya_rupiah'] ?? null) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="mt-6 flex min-h-64 flex-col items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-8 text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-blue-700 shadow-sm">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 14l4-4 3 3 6-7"/>
                        </svg>
                    </div>

                    <p class="mt-3 text-sm font-semibold text-slate-800">Belum ada data tren</p>
                    <p class="mt-1 max-w-sm text-xs leading-5 text-slate-500">
                        Tren akan tampil setelah tersedia data WFH yang telah dikonfirmasi pada periode ini.
                    </p>
                </div>
            @endif
        </article>

        <!-- PUBLIC INFORMATION -->
        <aside class="space-y-5">
            <article class="rounded-2xl border border-blue-100 bg-blue-50 p-5">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-blue-700 shadow-sm">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11v5m0-8h.01"/>
                    </svg>
                </div>

                <h3 class="mt-4 text-base font-bold text-blue-950">Tentang Dashboard</h3>
                <p class="mt-2 text-sm leading-6 text-blue-900/80">
                    Dashboard ini menyajikan informasi mengenai pelaksanaan WFH dan estimasi efisiensi penggunaan sumber daya operasional sebagai bahan pemantauan dan evaluasi penerapan kebijakan WFH.
                </p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-2">
                    <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7"/>
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-900">Metode Perhitungan</h3>
                </div>

                <p class="mt-3 text-sm leading-6 text-slate-600">
                    Penghematan air dan listrik dihitung menggunakan asumsi per hari WFH. Penghematan BBM menggunakan estimasi BBM pada data pelaksanaan, sedangkan pengurangan emisi dihitung dari BBM yang dihemat dan faktor emisinya. Penghematan biaya merupakan gabungan estimasi biaya BBM, air, dan listrik.
                </p>
            </article>

            <article class="rounded-2xl border border-amber-100 bg-amber-50 p-5">
                <h3 class="text-sm font-bold text-amber-950">Catatan estimasi</h3>
                <p class="mt-2 text-xs leading-5 text-amber-900/80">
                    Nilai yang ditampilkan merupakan estimasi berdasarkan data dan asumsi perhitungan. Hasilnya bukan pengukuran langsung konsumsi sumber daya.
                </p>
            </article>
        </aside>
    </section>

    <!-- LOGIN CTA -->
    <section class="rounded-2xl border border-slate-200 bg-white px-5 py-5 shadow-sm sm:flex sm:items-center sm:justify-between sm:gap-6 sm:px-6">
        <div>
            <h2 class="font-bold text-slate-900">Pegawai BLSDM Komdigi?</h2>
            <p class="mt-1 text-sm text-slate-500">
                Masuk ke akun untuk melihat jadwal dan mengelola konfirmasi WFH.
            </p>
        </div>

        <a href="{{ url('/login') }}" class="mt-4 inline-flex shrink-0 items-center justify-center rounded-lg border border-blue-700 px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50 sm:mt-0">
            Masuk ke akun
            <svg class="ml-2 h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
            </svg>
        </a>
    </section>
</main>

<!-- FOOTER -->
<footer class="mt-4 border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-5 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
        <p>&copy; {{ date('Y') }} BLSDM Komdigi Banjarmasin</p>
        <p>Dashboard Monitoring WFH</p>
    </div>
</footer>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const periode = document.getElementById('periode');
        const filterMingguan = document.getElementById('filter-mingguan');
        const filterBulanan = document.getElementById('filter-bulanan');
        const tanggalMinggu = document.getElementById('tanggal_minggu');
        const bulan = document.getElementById('bulan');

        function aturFilterPeriode() {
            const mingguan = periode.value === 'mingguan';

            filterMingguan.classList.toggle('hidden', !mingguan);
            filterBulanan.classList.toggle('hidden', mingguan);

            tanggalMinggu.disabled = !mingguan;
            bulan.disabled = mingguan;
        }

        periode.addEventListener('change', aturFilterPeriode);
        aturFilterPeriode();
    });
</script>

</body>
</html>
