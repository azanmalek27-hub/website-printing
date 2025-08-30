<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class CreateSuperAdmin extends Command
{
    protected $signature = 'make:super-admin';
    protected $description = 'Create super admin user and setup system';

    public function handle()
    {
        // Create super-admin role if not exists
        if (!Role::where('name', 'super-admin')->exists()) {
            $role = Role::create(['name' => 'super-admin']);
            $role->givePermissionTo(Permission::all());
            $this->info('Super admin role created successfully');
        }

        // Create Super Admin
        $superAdmin = User::firstOrCreate(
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
                'company' => 'PrintBanner System',
                'address' => 'System Admin',
                'active' => true,
            ]
        );

        if (!$superAdmin->hasRole('super-admin')) {
            $superAdmin->assignRole('super-admin');
        }

        // Create Regular Admin
        $admin = User::firstOrCreate(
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
                'company' => 'PrintBanner System',
                'address' => 'System Manager',
                'active' => true,
            ]
        );

        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Create Sample Customer
        $customer = User::firstOrCreate(
            ['email' => 'john@example.com'],
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '+60111111111',
                'whatsapp_phone' => '+60111111111',
                'company' => 'ABC Sdn Bhd',
                'address' => '123 Jalan Utama, Kuala Lumpur',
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

        $this->info('System users created successfully!');
        $this->info('Super Admin: admin@printbanner.com / admin123');
        $this->info('Manager: manager@printbanner.com / manager123');
        $this->info('Customer: john@example.com / password123');

        return Command::SUCCESS;
    }
}