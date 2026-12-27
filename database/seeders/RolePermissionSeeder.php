<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cache permission Spatie sebelum mengisi ulang data RBAC
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissionGroups = [
            'agenda' => ['lihat', 'tambah', 'ubah', 'hapus', 'terbitkan'],
            'berita' => ['lihat', 'tambah', 'ubah', 'hapus', 'terbitkan'],
            'pengumuman' => ['lihat', 'tambah', 'ubah', 'hapus', 'terbitkan'],
            'hero_slider' => ['lihat', 'tambah', 'ubah', 'hapus'],
            'sambutan' => ['lihat', 'ubah'],
            'visi_misi' => ['lihat', 'tambah', 'ubah', 'hapus'],
            'prodi' => ['lihat', 'tambah', 'ubah', 'hapus'],
            'fasilitas' => ['lihat', 'tambah', 'ubah', 'hapus'],
            'testimoni' => ['lihat', 'tambah', 'ubah', 'hapus'],
            'tautan_sistem' => ['lihat', 'tambah', 'ubah', 'hapus'],
            'pengguna' => ['lihat', 'tambah', 'ubah', 'hapus'],
            'pengaturan' => ['lihat', 'ubah'],
        ];

        $allPermissions = [];
        foreach ($permissionGroups as $modul => $aksiList) {
            foreach ($aksiList as $aksi) {
                $name = "{$modul}.{$aksi}";
                Permission::query()->firstOrCreate([
                    'name' => $name,
                    'guard_name' => 'web',
                ]);
                $allPermissions[] = $name;
            }
        }

        // Hanya 2 role sesuai revisi rencana dan matriks RBAC di docs/PRD.md
        $superAdminRole = Role::query()->firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);
        $superAdminRole->syncPermissions($allPermissions);

        $editorPermissions = [
            'agenda.lihat',
            'agenda.tambah',
            'agenda.ubah',
            'berita.lihat',
            'berita.tambah',
            'berita.ubah',
            'pengumuman.lihat',
            'pengumuman.tambah',
            'pengumuman.ubah',
        ];

        $editorRole = Role::query()->firstOrCreate([
            'name' => 'editor',
            'guard_name' => 'web',
        ]);
        $editorRole->syncPermissions($editorPermissions);

        // 3 akun uji dengan sandi kuat (dapat di-override melalui variabel environment)
        $superAdmin = User::query()->updateOrCreate(
            ['email' => 'superadmin@uia.ac.id'],
            [
                'name' => 'H. Ahmad Ridwan',
                'password' => Hash::make(env('SEED_SUPER_ADMIN_PASSWORD', 'UiaAdmin#2026!')),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $superAdmin->syncRoles([$superAdminRole]);

        $editor = User::query()->updateOrCreate(
            ['email' => 'editor@uia.ac.id'],
            [
                'name' => 'Siti Nurhaliza, M.I.Kom.',
                'password' => Hash::make(env('SEED_EDITOR_PASSWORD', 'UiaEditor#2026!')),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $editor->syncRoles([$editorRole]);

        // Akun tanpa role untuk menguji penolakan HTTP 403 saat mengakses /admin
        $regularUser = User::query()->updateOrCreate(
            ['email' => 'pengguna@uia.ac.id'],
            [
                'name' => 'Muhammad Farhan',
                'password' => Hash::make(env('SEED_USER_PASSWORD', 'UiaUser#2026!')),
                'email_verified_at' => now(),
                'is_active' => true,
            ]
        );
        $regularUser->syncRoles([]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
