<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class FixAdminLogin extends Command
{
    protected $signature = 'fix:admin-login';
    protected $description = 'Fix admin login by ensuring proper roles and credentials';

    public function handle()
    {
        $this->info('Fixing admin login...');
        
        // Check if roles exist
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        
        $this->info('Roles checked/created successfully');
        
        // Create or update super admin
        $superAdmin = User::updateOrCreate(
            ['email' => 'admin@printbanner.com'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@printbanner.com',
                'phone' => '+60123456789',
                'whatsapp_phone' => '+60123456789',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
                'tier' => 'premium',
                'token_balance' => 1000.00,
                'active' => true,
            ]
        );
        
        if (!$superAdmin->hasRole('super-admin')) {
            $superAdmin->assignRole('super-admin');
        }
        
        $this->info('Super Admin created/updated: admin@printbanner.com / admin123');
        
        // Create or update regular admin
        $admin = User::updateOrCreate(
            ['email' => 'manager@printbanner.com'],
            [
                'name' => 'Print Manager',
                'email' => 'manager@printbanner.com',
                'phone' => '+60987654321',
                'whatsapp_phone' => '+60987654321',
                'password' => Hash::make('manager123'),
                'email_verified_at' => now(),
                'tier' => 'premium',
                'token_balance' => 500.00,
                'active' => true,
            ]
        );
        
        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }
        
        $this->info('Admin created/updated: manager@printbanner.com / manager123');
        
        // Create sample customer
        $customer = User::updateOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '+60111111111',
                'whatsapp_phone' => '+60111111111',
                'tier' => 'gold',
                'token_balance' => 100.00,
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
                'active' => true,
            ]
        );
        
        if (!$customer->hasRole('customer')) {
            $customer->assignRole('customer');
        }
        
        $this->info('Customer created/updated: john@example.com / password123');
        
        $this->info('Admin login fixed! Try logging in now.');
        
        return Command::SUCCESS;
    }
}