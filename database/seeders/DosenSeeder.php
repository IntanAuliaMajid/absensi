<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('dosen')->insert([
            [
                'nidn' => '01010101',
                'nama_dosen' => 'Dr. Budi Santoso',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nidn' => '02020202',
                'nama_dosen' => 'Dr. Siti Aminah',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nidn' => '03030303',
                'nama_dosen' => 'Andi Pratama, M.Kom',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
