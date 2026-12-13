<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Asumsi Efisiensi WFH
    |--------------------------------------------------------------------------
    | Nilai awal berikut hanya asumsi estimasi.
    | Sesuaikan dengan data resmi instansi jika tersedia.
    */

    'air' => [
        // Estimasi air kantor yang dihindari per pegawai per hari WFH.
        'liter_per_pegawai_per_hari' => 20,

        // Tarif air dalam rupiah per meter kubik.
        'tarif_per_m3' => 8000,
    ],

    'listrik' => [
        // Estimasi listrik kantor yang dihindari per pegawai per hari WFH.
        'kwh_per_pegawai_per_hari' => 1.5,

        // Tarif listrik estimasi rupiah per kWh.
        'tarif_per_kwh' => 1444.70,
    ],

    'bbm' => [
        // Nilai awal estimasi. Sesuaikan dengan jenis BBM yang digunakan.
        'harga_per_liter' => 10000,
    ],
];
