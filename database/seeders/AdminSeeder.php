<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('admin')->insert([
            [
                'nama_admin' => 'bambang subroto',
                'password' => '1234', // Dalam Laravel, sebaiknya pakai Hash, tapi untuk kompatibilitas
                'kode_admin' => 'admin1',
                'no_tlp' => '085749051409',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_admin' => 'esti sitanggang',
                'password' => '4321',
                'kode_admin' => 'admin2',
                'no_tlp' => '085870283409',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}