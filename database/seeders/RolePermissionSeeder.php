<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // Dashboard permissions
            ['name' => 'dashboard.view', 'display_name' => 'Lihat Dashboard', 'group' => 'Dashboard'],
            
            // Case management permissions
            ['name' => 'cases.view', 'display_name' => 'Lihat Kasus', 'group' => 'Kasus'],
            ['name' => 'cases.create', 'display_name' => 'Buat Kasus', 'group' => 'Kasus'],
            ['name' => 'cases.edit', 'display_name' => 'Edit Kasus', 'group' => 'Kasus'],
            ['name' => 'cases.delete', 'display_name' => 'Hapus Kasus', 'group' => 'Kasus'],
            ['name' => 'cases.approve', 'display_name' => 'Setujui Kasus', 'group' => 'Kasus'],
            
            // Report management permissions
            ['name' => 'reports.view', 'display_name' => 'Lihat Laporan', 'group' => 'Laporan'],
            ['name' => 'reports.create', 'display_name' => 'Buat Laporan', 'group' => 'Laporan'],
            ['name' => 'reports.edit', 'display_name' => 'Edit Laporan', 'group' => 'Laporan'],
            ['name' => 'reports.delete', 'display_name' => 'Hapus Laporan', 'group' => 'Laporan'],
            ['name' => 'reports.approve', 'display_name' => 'Setujui Laporan', 'group' => 'Laporan'],
            
            // Evidence management permissions
            ['name' => 'evidence.view', 'display_name' => 'Lihat Bukti', 'group' => 'Bukti'],
            ['name' => 'evidence.create', 'display_name' => 'Buat Bukti', 'group' => 'Bukti'],
            ['name' => 'evidence.edit', 'display_name' => 'Edit Bukti', 'group' => 'Bukti'],
            ['name' => 'evidence.delete', 'display_name' => 'Hapus Bukti', 'group' => 'Bukti'],
            
            // Suspect management permissions
            ['name' => 'suspects.view', 'display_name' => 'Lihat Tersangka', 'group' => 'Tersangka'],
            ['name' => 'suspects.create', 'display_name' => 'Buat Tersangka', 'group' => 'Tersangka'],
            ['name' => 'suspects.edit', 'display_name' => 'Edit Tersangka', 'group' => 'Tersangka'],
            ['name' => 'suspects.delete', 'display_name' => 'Hapus Tersangka', 'group' => 'Tersangka'],
            
            // Location management permissions
            ['name' => 'locations.view', 'display_name' => 'Lihat Lokasi', 'group' => 'Lokasi'],
            ['name' => 'locations.create', 'display_name' => 'Buat Lokasi', 'group' => 'Lokasi'],
            ['name' => 'locations.edit', 'display_name' => 'Edit Lokasi', 'group' => 'Lokasi'],
            ['name' => 'locations.delete', 'display_name' => 'Hapus Lokasi', 'group' => 'Lokasi'],
            
            // User management permissions
            ['name' => 'users.view', 'display_name' => 'Lihat User', 'group' => 'User'],
            ['name' => 'users.create', 'display_name' => 'Buat User', 'group' => 'User'],
            ['name' => 'users.edit', 'display_name' => 'Edit User', 'group' => 'User'],
            ['name' => 'users.delete', 'display_name' => 'Hapus User', 'group' => 'User'],
            
            // Role management permissions
            ['name' => 'roles.view', 'display_name' => 'Lihat Role', 'group' => 'Role'],
            ['name' => 'roles.create', 'display_name' => 'Buat Role', 'group' => 'Role'],
            ['name' => 'roles.edit', 'display_name' => 'Edit Role', 'group' => 'Role'],
            ['name' => 'roles.delete', 'display_name' => 'Hapus Role', 'group' => 'Role'],
            
            // Permission management permissions
            ['name' => 'permissions.view', 'display_name' => 'Lihat Permission', 'group' => 'Permission'],
            ['name' => 'permissions.create', 'display_name' => 'Buat Permission', 'group' => 'Permission'],
            ['name' => 'permissions.edit', 'display_name' => 'Edit Permission', 'group' => 'Permission'],
            ['name' => 'permissions.delete', 'display_name' => 'Hapus Permission', 'group' => 'Permission'],
            
            // Statistics permissions
            ['name' => 'statistics.view', 'display_name' => 'Lihat Statistik', 'group' => 'Statistik'],
            
            // Map permissions
            ['name' => 'map.view', 'display_name' => 'Lihat Peta', 'group' => 'Peta'],
            ['name' => 'map.manage', 'display_name' => 'Kelola Peta', 'group' => 'Peta'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Create roles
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
                    'locations.edit',
                    'statistics.view',
                    'map.view'
                ])->pluck('id')->toArray()
            ],
            [
                'name' => 'reporter',
                'display_name' => 'Pelapor',
                'description' => 'Pelapor yang dapat membuat laporan',
                'permissions' => Permission::whereIn('name', [
                    'dashboard.view',
                    'reports.view',
                    'reports.create',
                    'map.view'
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
                    'locations.view',
                    'statistics.view',
                    'map.view'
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