<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin Role
        $superAdminRole = Role::firstOrCreate(
            ['name' => 'super_admin'],
            [
                'display_name' => 'Super Administrator',
                'description' => 'Super Administrator dengan akses penuh ke semua fitur sistem',
                'is_active' => true,
            ]
        );

        // Create all permissions for Super Admin
        $permissions = [
            // Dashboard permissions
            ['name' => 'dashboard.view', 'display_name' => 'View Dashboard', 'description' => 'Akses untuk melihat dashboard utama'],
            
            // Cases permissions
            ['name' => 'cases.view', 'display_name' => 'View Cases', 'description' => 'Akses untuk melihat daftar kasus'],
            ['name' => 'cases.create', 'display_name' => 'Create Cases', 'description' => 'Akses untuk membuat kasus baru'],
            ['name' => 'cases.edit', 'display_name' => 'Edit Cases', 'description' => 'Akses untuk mengedit kasus'],
            ['name' => 'cases.delete', 'display_name' => 'Delete Cases', 'description' => 'Akses untuk menghapus kasus'],
            ['name' => 'cases.export', 'display_name' => 'Export Cases', 'description' => 'Akses untuk export data kasus'],
            
            // Reports permissions
            ['name' => 'reports.view', 'display_name' => 'View Reports', 'description' => 'Akses untuk melihat daftar laporan'],
            ['name' => 'reports.create', 'display_name' => 'Create Reports', 'description' => 'Akses untuk membuat laporan baru'],
            ['name' => 'reports.edit', 'display_name' => 'Edit Reports', 'description' => 'Akses untuk mengedit laporan'],
            ['name' => 'reports.delete', 'display_name' => 'Delete Reports', 'description' => 'Akses untuk menghapus laporan'],
            ['name' => 'reports.approve', 'display_name' => 'Approve Reports', 'description' => 'Akses untuk menyetujui laporan'],
            ['name' => 'reports.export', 'display_name' => 'Export Reports', 'description' => 'Akses untuk export data laporan'],
            
            // Suspects permissions
            ['name' => 'suspects.view', 'display_name' => 'View Suspects', 'description' => 'Akses untuk melihat daftar tersangka'],
            ['name' => 'suspects.create', 'display_name' => 'Create Suspects', 'description' => 'Akses untuk menambah tersangka baru'],
            ['name' => 'suspects.edit', 'display_name' => 'Edit Suspects', 'description' => 'Akses untuk mengedit data tersangka'],
            ['name' => 'suspects.delete', 'display_name' => 'Delete Suspects', 'description' => 'Akses untuk menghapus data tersangka'],
            
            // Evidence permissions
            ['name' => 'evidence.view', 'display_name' => 'View Evidence', 'description' => 'Akses untuk melihat daftar barang bukti'],
            ['name' => 'evidence.create', 'display_name' => 'Create Evidence', 'description' => 'Akses untuk menambah barang bukti baru'],
            ['name' => 'evidence.edit', 'display_name' => 'Edit Evidence', 'description' => 'Akses untuk mengedit data barang bukti'],
            ['name' => 'evidence.delete', 'display_name' => 'Delete Evidence', 'description' => 'Akses untuk menghapus data barang bukti'],
            ['name' => 'evidence.dispose', 'display_name' => 'Dispose Evidence', 'description' => 'Akses untuk mengafkir barang bukti'],
            
            // Locations permissions
            ['name' => 'locations.view', 'display_name' => 'View Locations', 'description' => 'Akses untuk melihat daftar lokasi'],
            ['name' => 'locations.create', 'display_name' => 'Create Locations', 'description' => 'Akses untuk menambah lokasi baru'],
            ['name' => 'locations.edit', 'display_name' => 'Edit Locations', 'description' => 'Akses untuk mengedit data lokasi'],
            ['name' => 'locations.delete', 'display_name' => 'Delete Locations', 'description' => 'Akses untuk menghapus data lokasi'],
            
            // Users permissions
            ['name' => 'users.view', 'display_name' => 'View Users', 'description' => 'Akses untuk melihat daftar user'],
            ['name' => 'users.create', 'display_name' => 'Create Users', 'description' => 'Akses untuk membuat user baru'],
            ['name' => 'users.edit', 'display_name' => 'Edit Users', 'description' => 'Akses untuk mengedit data user'],
            ['name' => 'users.delete', 'display_name' => 'Delete Users', 'description' => 'Akses untuk menghapus user'],
            ['name' => 'users.activate', 'display_name' => 'Activate Users', 'description' => 'Akses untuk mengaktifkan/menonaktifkan user'],
            
            // Roles permissions
            ['name' => 'roles.view', 'display_name' => 'View Roles', 'description' => 'Akses untuk melihat daftar role'],
            ['name' => 'roles.create', 'display_name' => 'Create Roles', 'description' => 'Akses untuk membuat role baru'],
            ['name' => 'roles.edit', 'display_name' => 'Edit Roles', 'description' => 'Akses untuk mengedit role'],
            ['name' => 'roles.delete', 'display_name' => 'Delete Roles', 'description' => 'Akses untuk menghapus role'],
            ['name' => 'roles.assign', 'display_name' => 'Assign Roles', 'description' => 'Akses untuk memberikan role kepada user'],
            
            // Permissions permissions
            ['name' => 'permissions.view', 'display_name' => 'View Permissions', 'description' => 'Akses untuk melihat daftar permission'],
            ['name' => 'permissions.create', 'display_name' => 'Create Permissions', 'description' => 'Akses untuk membuat permission baru'],
            ['name' => 'permissions.edit', 'display_name' => 'Edit Permissions', 'description' => 'Akses untuk mengedit permission'],
            ['name' => 'permissions.delete', 'display_name' => 'Delete Permissions', 'description' => 'Akses untuk menghapus permission'],
            
            // System permissions
            ['name' => 'system.settings', 'display_name' => 'System Settings', 'description' => 'Akses untuk mengatur pengaturan sistem'],
            ['name' => 'system.backup', 'display_name' => 'System Backup', 'description' => 'Akses untuk backup sistem'],
            ['name' => 'system.logs', 'display_name' => 'System Logs', 'description' => 'Akses untuk melihat log sistem'],
            ['name' => 'system.maintenance', 'display_name' => 'System Maintenance', 'description' => 'Akses untuk maintenance sistem'],
            
            // Analytics permissions
            ['name' => 'analytics.view', 'display_name' => 'View Analytics', 'description' => 'Akses untuk melihat analytics dan statistik'],
            ['name' => 'analytics.export', 'display_name' => 'Export Analytics', 'description' => 'Akses untuk export data analytics'],
            
            // Profile permissions
            ['name' => 'profile.view', 'display_name' => 'View Profile', 'description' => 'Akses untuk melihat profil sendiri'],
            ['name' => 'profile.edit', 'display_name' => 'Edit Profile', 'description' => 'Akses untuk mengedit profil sendiri'],
        ];

        // Create permissions
        foreach ($permissions as $permissionData) {
            Permission::firstOrCreate(
                ['name' => $permissionData['name']],
                [
                    'display_name' => $permissionData['display_name'],
                    'description' => $permissionData['description'],
                    'is_active' => true,
                ]
            );
        }

        // Get all permissions
        $allPermissions = Permission::all();

        // Assign all permissions to Super Admin role
        $superAdminRole->permissions()->sync($allPermissions->pluck('id'));

        // Create Super Admin user if not exists
        $superAdminUser = User::firstOrCreate(
            ['email' => 'superadmin@sig-narkoba-kalbar.com'],
            [
                'username' => 'superadmin',
                'full_name' => 'Super Administrator',
                'password' => bcrypt('SuperAdmin123!'),
                'phone_number' => '081234567890',
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        // Assign Super Admin role to user
        $superAdminUser->roles()->syncWithoutDetaching([$superAdminRole->id]);

        $this->command->info('Super Admin role and user created successfully!');
        $this->command->info('Super Admin Login Credentials:');
        $this->command->info('Email: superadmin@sig-narkoba-kalbar.com');
        $this->command->info('Password: SuperAdmin123!');
        $this->command->info('Total Permissions: ' . $allPermissions->count());
    }
}
