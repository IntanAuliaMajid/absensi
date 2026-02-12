<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Absensi;

class AbsensiSeeder extends Seeder
{
    public function run(): void
    {
        Absensi::insert([
            [
                'nama_mahasiswa' => 'Budi Santoso',
                'tanggal' => '2026-02-01',
                'status' => 'Hadir',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mahasiswa' => 'Siti Aisyah',
                'tanggal' => '2026-02-01',
                'status' => 'Izin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_mahasiswa' => 'Andi Wijaya',
                'tanggal' => '2026-02-01',
                'status' => 'Sakit',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}