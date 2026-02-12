<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KrsSeeder extends Seeder
{
    public function run(): void
    {
        $users = DB::table('users')->pluck('id');
        $kelas = DB::table('kelas')->pluck('id');

        $data = [];

        foreach ($users as $user) {
            foreach ($kelas->take(2) as $k) { // tiap user ambil 2 kelas
                $data[] = [
                    'user_id' => $user,
                    'kelas_id' => $k,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('krs')->insert($data);
    }
}
