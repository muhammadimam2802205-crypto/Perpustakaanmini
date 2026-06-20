<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MemberSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('member')->insert([
            'nisn' => 202301,
            'kode_member' => 'mem01',
            'nama' => 'mangandaralam sakti',
            'password' => Hash::make('1234'), // Gunakan Hash
            'jenis_kelamin' => 'Laki laki',
            'kelas' => 'XI',
            'jurusan' => 'Rekayasa Perangkat Lunak',
            'no_tlp' => '081383877025',
            'tgl_pendaftaran' => '2023-10-22',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}