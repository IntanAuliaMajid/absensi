<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DosenSeeder extends Seeder
{
    public function run(): void
    {
        // Define some sample dosen with optional user emails
        $dosenList = [
            [
                'nidn' => '01010101',
                'nama_dosen' => 'Dr. Budi Santoso',
                'user_email' => 'budi@example.test',
            ],
            [
                'nidn' => '02020202',
                'nama_dosen' => 'Dr. Siti Aminah',
                'user_email' => 'siti@example.test',
            ],
            [
                'nidn' => '03030303',
                'nama_dosen' => 'Andi Pratama, M.Kom',
                'user_email' => 'andi@example.test',
            ],
        ];

        foreach ($dosenList as $d) {
            // create or find user
            $user = User::where('email', $d['user_email'])->first();

            if (!$user) {
                $user = User::create([
                    'name' => $d['nama_dosen'],
                    'email' => $d['user_email'],
                    'password' => Hash::make('password'),
                ]);
            }

            // insert dosen row, link to user
            DB::table('dosen')->updateOrInsert(
                ['nidn' => $d['nidn']],
                [
                    'nama_dosen' => $d['nama_dosen'],
                    'user_id' => $user->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
