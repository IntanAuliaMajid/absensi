<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('matakuliah')->insert([
            [
                'kode_matakuliah' => 'IF101',
                'nama_matakuliah' => 'Algoritma dan Pemrograman',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_matakuliah' => 'IF102',
                'nama_matakuliah' => 'Basis Data',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_matakuliah' => 'IF103',
                'nama_matakuliah' => 'Struktur Data',
                'sks' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kode_matakuliah' => 'IF104',
                'nama_matakuliah' => 'Pemrograman Web',
                'sks' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
