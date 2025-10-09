<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class AssignAdminRoleSeeder extends Seeder
{
    
    public function run(): void
    {

        $adminRole = Role::where('name', 'admin')->first();
        
        if (!$adminRole) {
            $this->command->error('Admin role not found. Please run RolePermissionSeeder first.');
            return;
        }

        $adminUsers = User::where('role', 'admin')->get();
        
        if ($adminUsers->count() > 0) {
            foreach ($adminUsers as $user) {

                $user->assignRole($adminRole);
                $this->command->info("Assigned admin role to user: {$user->full_name}");
            }
        } else {
            $this->command->warn('No admin users found in the old system.');
        }

        $firstUser = User::first();
        if ($firstUser && !$firstUser->hasRole('admin')) {
            $firstUser->assignRole($adminRole);
            $this->command->info("Assigned admin role to first user: {$firstUser->full_name}");
        }
    }
}