<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Pertemuan;
use Illuminate\Support\Str;

class PertemuanSeeder extends Seeder
{
    public function run(): void
    {
        $semuaKelas = Kelas::all();

        foreach ($semuaKelas as $kelas) {

            for ($i = 1; $i <= 16; $i++) {

                Pertemuan::create([
                    'kelas_id' => $kelas->id,
                    'pertemuan_ke' => $i,
                    'qr_token' => Str::random(40),
                    'is_active' => false,
                ]);

            }
        }
    }
}
