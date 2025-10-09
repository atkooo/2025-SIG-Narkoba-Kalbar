<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    
    public function run(): void
    {
        // Hapus semua data dengan urutan yang benar untuk menghindari foreign key constraint
        DB::table('role_permission')->delete();
        DB::table('user_role')->delete();
        DB::table('permissions')->delete();
        DB::table('roles')->delete();

        $permissions = [
            // Dashboard - fitur sudah ada
            ['name' => 'dashboard.view', 'display_name' => 'Lihat Dashboard', 'group' => 'Dashboard'],

            // Cases - fitur sudah ada
            ['name' => 'cases.view', 'display_name' => 'Lihat Kasus', 'group' => 'Kasus'],
            ['name' => 'cases.create', 'display_name' => 'Buat Kasus', 'group' => 'Kasus'],
            ['name' => 'cases.edit', 'display_name' => 'Edit Kasus', 'group' => 'Kasus'],
            ['name' => 'cases.delete', 'display_name' => 'Hapus Kasus', 'group' => 'Kasus'],

            // Reports - fitur sudah ada
            ['name' => 'reports.view', 'display_name' => 'Lihat Laporan', 'group' => 'Laporan'],
            ['name' => 'reports.create', 'display_name' => 'Buat Laporan', 'group' => 'Laporan'],
            ['name' => 'reports.edit', 'display_name' => 'Edit Laporan', 'group' => 'Laporan'],
            ['name' => 'reports.delete', 'display_name' => 'Hapus Laporan', 'group' => 'Laporan'],
            ['name' => 'reports.approve', 'display_name' => 'Setujui Laporan', 'group' => 'Laporan'],

            // Evidence - fitur sudah ada
            ['name' => 'evidence.view', 'display_name' => 'Lihat Bukti', 'group' => 'Bukti'],
            ['name' => 'evidence.create', 'display_name' => 'Buat Bukti', 'group' => 'Bukti'],
            ['name' => 'evidence.edit', 'display_name' => 'Edit Bukti', 'group' => 'Bukti'],
            ['name' => 'evidence.delete', 'display_name' => 'Hapus Bukti', 'group' => 'Bukti'],

            // Suspects - fitur sudah ada
            ['name' => 'suspects.view', 'display_name' => 'Lihat Tersangka', 'group' => 'Tersangka'],
            ['name' => 'suspects.create', 'display_name' => 'Buat Tersangka', 'group' => 'Tersangka'],
            ['name' => 'suspects.edit', 'display_name' => 'Edit Tersangka', 'group' => 'Tersangka'],
            ['name' => 'suspects.delete', 'display_name' => 'Hapus Tersangka', 'group' => 'Tersangka'],

            // Locations - fitur sudah ada
            ['name' => 'locations.view', 'display_name' => 'Lihat Lokasi', 'group' => 'Lokasi'],
            ['name' => 'locations.create', 'display_name' => 'Buat Lokasi', 'group' => 'Lokasi'],
            ['name' => 'locations.edit', 'display_name' => 'Edit Lokasi', 'group' => 'Lokasi'],
            ['name' => 'locations.delete', 'display_name' => 'Hapus Lokasi', 'group' => 'Lokasi'],

            // Roles - fitur sudah ada
            ['name' => 'roles.view', 'display_name' => 'Lihat Role', 'group' => 'Role'],
            ['name' => 'roles.create', 'display_name' => 'Buat Role', 'group' => 'Role'],
            ['name' => 'roles.edit', 'display_name' => 'Edit Role', 'group' => 'Role'],
            ['name' => 'roles.delete', 'display_name' => 'Hapus Role', 'group' => 'Role'],

            // Permissions - fitur sudah ada
            ['name' => 'permissions.view', 'display_name' => 'Lihat Permission', 'group' => 'Permission'],
            ['name' => 'permissions.create', 'display_name' => 'Buat Permission', 'group' => 'Permission'],
            ['name' => 'permissions.edit', 'display_name' => 'Edit Permission', 'group' => 'Permission'],
            ['name' => 'permissions.delete', 'display_name' => 'Hapus Permission', 'group' => 'Permission'],

            // Catatan: statistics dan map dihapus karena:
            // - statistics: tidak ada controller Statistics di dashboard (hanya public)
            // - map: tidak ada controller Map di dashboard (hanya public)
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Admin',
                'description' => 'Memiliki akses penuh ke semua fitur sistem',
                'permissions' => Permission::all()->pluck('id')->toArray()
            ],
            [
                'name' => 'admin',
                'display_name' => 'Admin',
                'description' => 'Admin dengan akses ke sebagian besar fitur',
                'permissions' => Permission::whereNotIn('name', [
                    'roles.delete',
                    'permissions.delete',
                    'users.delete'
                ])->pluck('id')->toArray()
            ],
            [
                'name' => 'investigator',
                'display_name' => 'Penyelidik',
                'description' => 'Penyelidik yang dapat mengelola kasus dan laporan',
                'permissions' => Permission::whereIn('name', [
                    'dashboard.view',
                    'cases.view',
                    'cases.create',
                    'cases.edit',
                    'reports.view',
                    'reports.create',
                    'reports.edit',
                    'evidence.view',
                    'evidence.create',
                    'evidence.edit',
                    'suspects.view',
                    'suspects.create',
                    'suspects.edit',
                    'locations.view',
                    'locations.create',
                    'locations.edit'
                ])->pluck('id')->toArray()
            ],
            [
                'name' => 'reporter',
                'display_name' => 'Pelapor',
                'description' => 'Pelapor yang dapat membuat laporan',
                'permissions' => Permission::whereIn('name', [
                    'dashboard.view',
                    'reports.view',
                    'reports.create'
                ])->pluck('id')->toArray()
            ],
            [
                'name' => 'viewer',
                'display_name' => 'Penonton',
                'description' => 'Hanya dapat melihat data tanpa mengubah',
                'permissions' => Permission::whereIn('name', [
                    'dashboard.view',
                    'cases.view',
                    'reports.view',
                    'evidence.view',
                    'suspects.view',
                    'locations.view'
                ])->pluck('id')->toArray()
            ]
        ];

        foreach ($roles as $roleData) {
            $permissions = $roleData['permissions'];
            unset($roleData['permissions']);
            
            $role = Role::create($roleData);
            $role->permissions()->sync($permissions);
        }
    }
}