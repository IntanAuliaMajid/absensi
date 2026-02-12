<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // ==============================
        // DAFTAR PERMISSIONS
        // ==============================

        $permissions = [
            // Mahasiswa
            'view-matakuliah',
            'view-pertemuan',
            'scan-qr-code',
            'view-my-attendance',

            // Dosen
            'view-dosen-dashboard',
            'manage-qr-code',
            'display-qr-code',
            'toggle-qr-activation',
            'view-class-details',
            'view-attendance-list',
            'view-attendance-report',
            'create-pertemuan',
            'edit-pertemuan',
            'delete-pertemuan',
            'regenerate-qr-token',

            // Admin
            'manage-system',
            'manage-permissions',
            'manage-roles',
            'manage-classes',
            'manage-users',
            'manage-dosen',
            'view-reports',
            'view-system-logs',
            'configure-settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // ==============================
        // ROLES
        // ==============================

        $mahasiswa = Role::firstOrCreate([
            'name' => 'mahasiswa',
            'guard_name' => 'web'
        ]);

        $dosen = Role::firstOrCreate([
            'name' => 'dosen',
            'guard_name' => 'web'
        ]);

        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        // ==============================
        // ASSIGN PERMISSION KE ROLE
        // ==============================

        $mahasiswa->syncPermissions([
            'view-matakuliah',
            'view-pertemuan',
            'scan-qr-code',
            'view-my-attendance',
        ]);

        $dosen->syncPermissions([
            'view-dosen-dashboard',
            'manage-qr-code',
            'display-qr-code',
            'toggle-qr-activation',
            'view-class-details',
            'view-attendance-list',
            'view-attendance-report',
            'create-pertemuan',
            'edit-pertemuan',
            'delete-pertemuan',
            'regenerate-qr-token',
        ]);

        $admin->syncPermissions([
            'manage-system',
            'manage-permissions',
            'manage-roles',
            'manage-classes',
            'manage-users',
            'manage-dosen',
            'view-reports',
            'view-system-logs',
            'configure-settings',
            // Admin dapat mengakses semua fitur mahasiswa dan dosen
            'view-matakuliah',
            'view-pertemuan',
            'scan-qr-code',
            'view-my-attendance',
            'view-dosen-dashboard',
            'manage-qr-code',
            'display-qr-code',
            'toggle-qr-activation',
            'view-class-details',
            'view-attendance-list',
            'view-attendance-report',
            'create-pertemuan',
            'edit-pertemuan',
            'delete-pertemuan',
            'regenerate-qr-token',
        ]);
    }
}
