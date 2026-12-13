<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kendaraan;

class KendaraanSeeder extends Seeder
{
    public function run(): void
    {
        $kendaraans = [
            [
                'nama_kendaraan' => 'Honda Beat 2020',
                'jenis_kendaraan' => 'Motor',
                'jenis_bbm' => 'Pertalite',
                'efisiensi_km_per_liter' => 45.00,
                'sumber_efisiensi' => 'Data simulasi pengujian',
            ],
            [
                'nama_kendaraan' => 'Yamaha NMAX 2023',
                'jenis_kendaraan' => 'Motor',
                'jenis_bbm' => 'Pertamax',
                'efisiensi_km_per_liter' => 40.00,
                'sumber_efisiensi' => 'Data simulasi pengujian',
            ],
            [
                'nama_kendaraan' => 'Honda Vario 160 2023',
                'jenis_kendaraan' => 'Motor',
                'jenis_bbm' => 'Pertalite',
                'efisiensi_km_per_liter' => 45.00,
                'sumber_efisiensi' => 'Data simulasi pengujian',
            ],
            [
                'nama_kendaraan' => 'Toyota Avanza 2022',
                'jenis_kendaraan' => 'Mobil',
                'jenis_bbm' => 'Pertalite',
                'efisiensi_km_per_liter' => 12.00,
                'sumber_efisiensi' => 'Data simulasi pengujian',
            ],
            [
                'nama_kendaraan' => 'Mitsubishi Xpander 2023',
                'jenis_kendaraan' => 'Mobil',
                'jenis_bbm' => 'Pertalite',
                'efisiensi_km_per_liter' => 13.00,
                'sumber_efisiensi' => 'Data simulasi pengujian',
            ],
        ];

        foreach ($kendaraans as $kendaraan) {
            Kendaraan::firstOrCreate(
                ['nama_kendaraan' => $kendaraan['nama_kendaraan']],
                $kendaraan
            );
        }
    }
}
