<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:super-admin 
                            {--email= : Email address for super admin}
                            {--username= : Username for super admin}
                            {--name= : Full name for super admin}
                            {--password= : Password for super admin}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new super admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating Super Admin User...');
        
        // Get inputs
        $email = $this->option('email') ?: $this->ask('Email address');
        $username = $this->option('username') ?: $this->ask('Username');
        $name = $this->option('name') ?: $this->ask('Full name');
        $password = $this->option('password') ?: $this->secret('Password');

        // Validate inputs
        $validator = Validator::make([
            'email' => $email,
            'username' => $username,
            'name' => $name,
            'password' => $password,
        ], [
            'email' => 'required|email|unique:users,email',
            'username' => 'required|string|unique:users,username',
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            $this->error('Validation failed:');
            foreach ($validator->errors()->all() as $error) {
                $this->error('- ' . $error);
            }
            return 1;
        }

        // Get super admin role
        $superAdminRole = Role::where('name', 'super_admin')->first();
        
        if (!$superAdminRole) {
            $this->error('Super Admin role not found! Please run the SuperAdminSeeder first.');
            return 1;
        }

        // Create user
        $user = User::create([
            'email' => $email,
            'username' => $username,
            'full_name' => $name,
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        // Assign super admin role
        $user->roles()->sync([$superAdminRole->id]);

        $this->info('Super Admin created successfully!');
        $this->table(
            ['Field', 'Value'],
            [
                ['Email', $email],
                ['Username', $username],
                ['Full Name', $name],
                ['Role', 'Super Administrator'],
                ['Status', 'Active'],
            ]
        );

        return 0;
    }
}