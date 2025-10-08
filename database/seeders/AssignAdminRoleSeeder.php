<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class AssignAdminRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin role
        $adminRole = Role::where('name', 'admin')->first();
        
        if (!$adminRole) {
            $this->command->error('Admin role not found. Please run RolePermissionSeeder first.');
            return;
        }

        // Get all users with role 'admin' in the old system
        $adminUsers = User::where('role', 'admin')->get();
        
        if ($adminUsers->count() > 0) {
            foreach ($adminUsers as $user) {
                // Assign admin role to user
                $user->assignRole($adminRole);
                $this->command->info("Assigned admin role to user: {$user->full_name}");
            }
        } else {
            $this->command->warn('No admin users found in the old system.');
        }

        // Also assign admin role to the first user if no admin users exist
        $firstUser = User::first();
        if ($firstUser && !$firstUser->hasRole('admin')) {
            $firstUser->assignRole($adminRole);
            $this->command->info("Assigned admin role to first user: {$firstUser->full_name}");
        }
    }
}