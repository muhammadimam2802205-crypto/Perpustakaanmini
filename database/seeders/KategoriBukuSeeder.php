<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriBukuSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = ['bisnis', 'filsafat', 'informatika', 'novel', 'sains'];
        foreach ($kategori as $item) {
            DB::table('kategori_buku')->insert([
                'kategori' => $item,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}