<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceLevel;

class ServiceLevelSeeder extends Seeder
{
    public function run(): void
    {
        $serviceLevels = [
            [
                'name' => '3 Working Days',
                'code' => 'NORMAL',
                'description' => 'Standard production time - 3 working days',
                'surcharge_percent' => 0.00,
                'lead_time_days' => 3,
                'active' => true,
                'sort_order' => 1
            ],
            [
                'name' => 'Next Day',
                'code' => 'NEXT_DAY',
                'description' => 'Express service - ready next working day',
                'surcharge_percent' => 30.00,
                'lead_time_days' => 1,
                'active' => true,
                'sort_order' => 2
            ],
            [
                'name' => 'Same Day',
                'code' => 'SAME_DAY', 
                'description' => 'Rush service - ready same day (before 5pm)',
                'surcharge_percent' => 50.00,
                'lead_time_days' => 0,
                'active' => true,
                'sort_order' => 3
            ],
            [
                'name' => '5 Working Days',
                'code' => 'ECONOMY',
                'description' => 'Economy service - 5 working days with discount',
                'surcharge_percent' => -10.00, // 10% discount
                'lead_time_days' => 5,
                'active' => true,
                'sort_order' => 4
            ],
            [
                'name' => '7 Working Days',
                'code' => 'BUDGET',
                'description' => 'Budget service - 7 working days with maximum discount',
                'surcharge_percent' => -15.00, // 15% discount
                'lead_time_days' => 7,
                'active' => true,
                'sort_order' => 5
            ]
        ];

        foreach ($serviceLevels as $level) {
            ServiceLevel::create($level);
        }
    }
}