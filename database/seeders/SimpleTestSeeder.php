<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SimpleTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        DB::table('roles')->insertOrIgnore([
            ['name' => 'admin', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'super-admin', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'customer', 'guard_name' => 'web', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Create admin user or get existing
        $existingAdmin = DB::table('users')->where('email', 'admin@printbanner.com')->first();
        if (!$existingAdmin) {
            $adminId = DB::table('users')->insertGetId([
                'name' => 'Super Admin',
                'email' => 'admin@printbanner.com',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
                'tier' => 'premium',
                'token_balance' => 1000,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $adminId = $existingAdmin->id;
        }

        // Assign role to admin
        $superAdminRole = DB::table('roles')->where('name', 'super-admin')->first();
        DB::table('model_has_roles')->insertOrIgnore([
            'role_id' => $superAdminRole->id,
            'model_type' => 'App\\Models\\User',
            'model_id' => $adminId,
        ]);

        // Create customer users
        for ($i = 1; $i <= 3; $i++) {
            $existingCustomer = DB::table('users')->where('email', "customer{$i}@test.com")->first();
            if (!$existingCustomer) {
                $customerId = DB::table('users')->insertGetId([
                    'name' => "Test Customer {$i}",
                    'email' => "customer{$i}@test.com",
                    'password' => Hash::make('customer123'),
                    'email_verified_at' => now(),
                    'tier' => ['normal', 'classic', 'gold'][array_rand(['normal', 'classic', 'gold'])],
                    'token_balance' => rand(100, 500),
                    'active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Assign customer role
                $customerRole = DB::table('roles')->where('name', 'customer')->first();
                DB::table('model_has_roles')->insertOrIgnore([
                    'role_id' => $customerRole->id,
                    'model_type' => 'App\\Models\\User',
                    'model_id' => $customerId,
                ]);
            }
        }

        // Create service levels
        DB::table('service_levels')->insertOrIgnore([
            [
                'name' => 'Standard',
                'code' => 'STD',
                'description' => 'Standard processing time',
                'lead_time_days' => 5,
                'surcharge_percent' => 0,
                'active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Express',
                'code' => 'EXP',
                'description' => 'Faster processing',
                'lead_time_days' => 3,
                'surcharge_percent' => 50,
                'active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create products
        DB::table('products')->insertOrIgnore([
            [
                'name' => 'Standard Banner',
                'slug' => 'standard-banner',
                'type' => 'banner',
                'description' => 'High quality vinyl banner',
                'base_price_per_sqft' => 5.50,
                'active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // Create test orders
        $serviceLevel = DB::table('service_levels')->first();
        $customers = DB::table('users')->join('model_has_roles', 'users.id', '=', 'model_has_roles.model_id')
                                       ->join('roles', 'model_has_roles.role_id', '=', 'roles.id')
                                       ->where('roles.name', 'customer')
                                       ->select('users.id')
                                       ->get();

        foreach ($customers as $customer) {
            DB::table('orders')->insert([
                'order_number' => 'PB2025' . str_pad(rand(1, 999), 6, '0', STR_PAD_LEFT),
                'user_id' => $customer->id,
                'service_level_id' => $serviceLevel->id,
                'subtotal' => $subtotal = rand(100, 400),
                'tax' => $tax = $subtotal * 0.06,
                'total' => $subtotal + $tax,
                'status' => ['pending', 'confirmed', 'production'][array_rand(['pending', 'confirmed', 'production'])],
                'created_at' => now()->subDays(rand(0, 10)),
                'updated_at' => now(),
            ]);
        }

        $this->command->info('✅ Simple test data seeded successfully!');
        $this->command->info('🔑 Admin Login: admin@printbanner.com / admin123');
        $this->command->info('👥 Customer logins: customer1@test.com through customer3@test.com / customer123');
    }
}