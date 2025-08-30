<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleAndPermissionSeeder::class,
            ProductSeeder::class,
            MachineSeeder::class,
            MaterialSeeder::class,
            ProductMachineMaterialSeeder::class,
            FinishingOptionSeeder::class,
            ServiceLevelSeeder::class,
            PriceRuleSeeder::class,
            UserSeeder::class,
        ]);
    }
}