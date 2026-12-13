<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pegawai;

class PegawaiSeeder extends Seeder
{
    public function run(): void
    {
        $pegawais = [
            [
                'nip' => '199001012020011001',
                'nama' => 'Andi Pratama',
                'jabatan' => 'Kepala Balai',
                'unit_kerja' => 'Balai Pelatihan SDM Komdigi Banjarmasin',
                'alamat_rumah' => 'Banjarmasin',
                'jarak_kantor_km' => 8.50,
                'status_pegawai' => 'Aktif',
            ],
            [
                'nip' => '199502152021012002',
                'nama' => 'Budi Santoso',
                'jabatan' => 'Staf Administrasi',
                'unit_kerja' => 'Balai Pelatihan SDM Komdigi Banjarmasin',
                'alamat_rumah' => 'Banjarmasin',
                'jarak_kantor_km' => 5.00,
                'status_pegawai' => 'Aktif',
            ],
            [
                'nip' => '199803202022011003',
                'nama' => 'Citra Lestari',
                'jabatan' => 'Staf Teknologi Informasi',
                'unit_kerja' => 'Balai Pelatihan SDM Komdigi Banjarmasin',
                'alamat_rumah' => 'Banjarbaru',
                'jarak_kantor_km' => 25.00,
                'status_pegawai' => 'Aktif',
            ],
            [
                'nip' => '199707102023011004',
                'nama' => 'Dedi Kurniawan',
                'jabatan' => 'Staf Pelatihan',
                'unit_kerja' => 'Balai Pelatihan SDM Komdigi Banjarmasin',
                'alamat_rumah' => 'Martapura',
                'jarak_kantor_km' => 30.00,
                'status_pegawai' => 'Aktif',
            ],
        ];

        foreach ($pegawais as $pegawai) {
            Pegawai::firstOrCreate(
                ['nip' => $pegawai['nip']],
                $pegawai
            );
        }
    }
}
