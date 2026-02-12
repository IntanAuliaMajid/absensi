<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TestUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create test mahasiswa user
        $mahasiswa = User::firstOrCreate([
            'email' => 'mahasiswa@example.com',
        ], [
            'name' => 'Tuhu Mahasiswa',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $mahasiswa->assignRole('mahasiswa');

        // Create test dosen user
        $dosen = User::firstOrCreate([
            'email' => 'dosen@example.com',
        ], [
            'name' => 'Tuhu Dosen',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $dosen->assignRole('dosen');

        // Create test admin user
        $admin = User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Tuhu Admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);
        $admin->assignRole('admin');
    }
}
