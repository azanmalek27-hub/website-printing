<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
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
            ]
        );

        if (!$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Create Sample Customer Users
        $customers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '+60111111111',
                'company' => 'ABC Sdn Bhd',
                'address' => '123 Jalan Utama, Kuala Lumpur',
                'tier' => 'gold',
                'token_balance' => 100.00,
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com', 
                'phone' => '+60222222222',
                'company' => 'XYZ Enterprise',
                'address' => '456 Jalan Kedua, Petaling Jaya',
                'tier' => 'classic',
                'token_balance' => 50.00,
            ],
            [
                'name' => 'Ahmad Rahman',
                'email' => 'ahmad@example.com',
                'phone' => '+60333333333',
                'company' => 'Rahman Trading',
                'address' => '789 Jalan Ketiga, Shah Alam',
                'tier' => 'normal',
                'token_balance' => 25.00,
            ],
        ];

        foreach ($customers as $customerData) {
            $customer = User::firstOrCreate(
                ['email' => $customerData['email']],
                array_merge($customerData, [
                    'password' => Hash::make('password123'),
                    'email_verified_at' => now(),
                ])
            );

            if (!$customer->hasRole('customer')) {
                $customer->assignRole('customer');
            }
        }

        $this->command->info('Admin users and sample customers created successfully!');
        $this->command->info('Super Admin: admin@printbanner.com / admin123');
        $this->command->info('Manager: manager@printbanner.com / manager123');
        $this->command->info('Customer: john@example.com / password123');
    }
}