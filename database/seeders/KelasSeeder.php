<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('kelas')->insert([
            [
                'nama_kelas' => 'A',
                'matakuliah_id' => 1,
                'dosen_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => 'B',
                'matakuliah_id' => 1,
                'dosen_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_kelas' => 'A',
                'matakuliah_id' => 2,
                'dosen_id' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

    }
}
