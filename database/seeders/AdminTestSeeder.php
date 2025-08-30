<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class AdminTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles if they don't exist
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // Create admin user if doesn't exist
        $adminUser = User::firstOrCreate(
            ['email' => 'admin@printbanner.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );
        $adminUser->assignRole('super-admin');

        // Create regular admin user
        $regularAdmin = User::firstOrCreate(
            ['email' => 'admin2@printbanner.com'],
            [
                'name' => 'Regular Admin',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );
        $regularAdmin->assignRole('admin');

        // Create some test customer users
        for ($i = 1; $i <= 5; $i++) {
            $customer = User::firstOrCreate(
                ['email' => "customer{$i}@test.com"],
                [
                    'name' => "Test Customer {$i}",
                    'password' => Hash::make('customer123'),
                    'email_verified_at' => now(),
                    'tier' => ['normal', 'classic', 'gold', 'premium'][array_rand(['normal', 'classic', 'gold', 'premium'])],
                    'token_balance' => rand(100, 1000),
                ]
            );
            $customer->assignRole('customer');
        }

        // Create some test products if they don't exist
        $products = [
            [
                'name' => 'Standard Banner',
                'slug' => 'standard-banner',
                'type' => 'banner',
                'description' => 'High quality vinyl banner for outdoor use',
                'base_price_per_sqft' => 5.50,
                'active' => true,
            ],
            [
                'name' => 'Premium Poster',
                'slug' => 'premium-poster',
                'type' => 'poster',
                'description' => 'High resolution poster printing',
                'base_price_per_sqft' => 3.75,
                'active' => true,
            ],
            [
                'name' => 'Custom Stickers',
                'slug' => 'custom-stickers',
                'type' => 'sticker',
                'description' => 'Weather resistant custom stickers',
                'base_price_per_sqft' => 8.25,
                'active' => true,
            ],
        ];

        foreach ($products as $productData) {
            Product::firstOrCreate(
                ['name' => $productData['name']],
                $productData
            );
        }

        // Create service levels if they don't exist
        $serviceLevels = [
            ['name' => 'Standard', 'code' => 'STD', 'lead_time_days' => 5, 'surcharge_percent' => 0.0, 'active' => true, 'sort_order' => 1],
            ['name' => 'Express', 'code' => 'EXP', 'lead_time_days' => 3, 'surcharge_percent' => 50.0, 'active' => true, 'sort_order' => 2],
            ['name' => 'Rush', 'code' => 'RSH', 'lead_time_days' => 1, 'surcharge_percent' => 100.0, 'active' => true, 'sort_order' => 3],
        ];

        foreach ($serviceLevels as $serviceLevel) {
            \App\Models\ServiceLevel::firstOrCreate(
                ['name' => $serviceLevel['name']],
                $serviceLevel
            );
        }

        // Create some test orders
        $customers = User::role('customer')->get();
        $products = Product::all();
        $serviceLevels = \App\Models\ServiceLevel::all();

        for ($i = 1; $i <= 10; $i++) {
            $customer = $customers->random();
            $serviceLevel = $serviceLevels->random();
            
            Order::firstOrCreate([
                'user_id' => $customer->id,
                'service_level_id' => $serviceLevel->id,
                'total' => rand(50, 500),
                'subtotal' => rand(45, 480),
                'tax' => rand(3, 30),
                'status' => ['pending', 'confirmed', 'production', 'ready', 'collected', 'cancelled'][array_rand(['pending', 'confirmed', 'production', 'ready', 'collected', 'cancelled'])],
                'created_at' => now()->subDays(rand(0, 30)),
            ]);
        }

        $this->command->info('✅ Admin test data seeded successfully!');
        $this->command->info('🔑 Admin Login: admin@printbanner.com / admin123');
        $this->command->info('🔑 Regular Admin: admin2@printbanner.com / admin123');
        $this->command->info('👥 Customer logins: customer1@test.com through customer5@test.com / customer123');
    }
}