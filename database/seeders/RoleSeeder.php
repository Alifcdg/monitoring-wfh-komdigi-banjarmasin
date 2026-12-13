<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Admin',
            'Pegawai',
            'Kepala Balai',
        ];

        foreach ($roles as $namaRole) {
            Role::firstOrCreate([
                'nama_role' => $namaRole,
            ]);
        }
    }
}
