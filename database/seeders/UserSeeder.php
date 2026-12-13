<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Pegawai;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil ID masing-masing role
        $roleAdmin = Role::where('nama_role', 'Admin')->firstOrFail();
        $rolePegawai = Role::where('nama_role', 'Pegawai')->firstOrFail();
        $roleKepalaBalai = Role::where('nama_role', 'Kepala Balai')->firstOrFail();

        // Ambil data pegawai berdasarkan NIP
        $pegawaiKepala = Pegawai::where('nip', '199001012020011001')->firstOrFail();
        $pegawaiBudi = Pegawai::where('nip', '199502152021012002')->firstOrFail();
        $pegawaiCitra = Pegawai::where('nip', '199803202022011003')->firstOrFail();
        $pegawaiDedi = Pegawai::where('nip', '199707102023011004')->firstOrFail();

        // Akun Admin
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'pegawai_id' => null,
                'role_id' => $roleAdmin->id_role,
                'password' => 'Admin123!',
                'status_akun' => 'Aktif',
            ]
        );

        // Akun Kepala Balai
        User::firstOrCreate(
            ['username' => 'kepala'],
            [
                'pegawai_id' => $pegawaiKepala->id_pegawai,
                'role_id' => $roleKepalaBalai->id_role,
                'password' => 'Kepala123!',
                'status_akun' => 'Aktif',
            ]
        );

        // Akun Pegawai
        $daftarPegawai = [
            [
                'pegawai' => $pegawaiBudi,
                'username' => 'budi',
            ],
            [
                'pegawai' => $pegawaiCitra,
                'username' => 'citra',
            ],
            [
                'pegawai' => $pegawaiDedi,
                'username' => 'dedi',
            ],
        ];

        foreach ($daftarPegawai as $data) {
            User::firstOrCreate(
                ['username' => $data['username']],
                [
                    'pegawai_id' => $data['pegawai']->id_pegawai,
                    'role_id' => $rolePegawai->id_role,
                    'password' => 'Pegawai123!',
                    'status_akun' => 'Aktif',
                ]
            );
        }
    }
}
