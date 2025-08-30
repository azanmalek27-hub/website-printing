<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@bannerprinting.com',
            'phone' => '+60123456789',
            'whatsapp_phone' => '+60123456789',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'tier' => 'premium',
            'token_balance' => 1000.00,
            'active' => true,
        ]);
        $admin->assignRole('admin');

        // Create staff user
        $staff = User::create([
            'name' => 'Staff User',
            'email' => 'staff@bannerprinting.com',
            'phone' => '+60123456780',
            'whatsapp_phone' => '+60123456780',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
            'tier' => 'gold',
            'token_balance' => 500.00,
            'active' => true,
        ]);
        $staff->assignRole('staff');

        // Create sample customers with different tiers
        $customers = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'phone' => '+60123456781',
                'tier' => 'normal',
                'token_balance' => 0.00
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'phone' => '+60123456782',
                'tier' => 'classic',
                'token_balance' => 50.00
            ],
            [
                'name' => 'Bob Johnson',
                'email' => 'bob@example.com',
                'phone' => '+60123456783',
                'tier' => 'gold',
                'token_balance' => 150.00
            ],
            [
                'name' => 'Alice Brown',
                'email' => 'alice@example.com',
                'phone' => '+60123456784',
                'tier' => 'premium',
                'token_balance' => 300.00
            ]
        ];

        foreach ($customers as $customerData) {
            $customer = User::create([
                'name' => $customerData['name'],
                'email' => $customerData['email'],
                'phone' => $customerData['phone'],
                'whatsapp_phone' => $customerData['phone'],
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'tier' => $customerData['tier'],
                'token_balance' => $customerData['token_balance'],
                'active' => true,
            ]);
            $customer->assignRole('customer');
        }

        // Create some test orders for demonstration
        // This would typically be done in a separate OrderSeeder
        // but included here for completeness of test data
    }
}