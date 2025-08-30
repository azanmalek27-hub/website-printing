<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PrintingTechnologySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $technologies = [
            [
                'name' => 'Eco-Solvent',
                'dpi_range' => '720x1440 DPI',
                'weatherproof' => false,
                'speed_factor' => 1.00,
                'price_multiplier' => 1.00,
                'description' => 'Standard eco-solvent printing for indoor and short-term outdoor use',
                'icon' => 'fas fa-leaf',
                'active' => true,
            ],
            [
                'name' => 'UV Printing',
                'dpi_range' => '1440x1440 DPI',
                'weatherproof' => true,
                'speed_factor' => 0.80,
                'price_multiplier' => 1.15,
                'description' => 'High-quality UV printing with excellent durability and weatherproofing',
                'icon' => 'fas fa-sun',
                'active' => true,
            ],
            [
                'name' => 'Latex Printing',
                'dpi_range' => '1200x1200 DPI',
                'weatherproof' => true,
                'speed_factor' => 1.20,
                'price_multiplier' => 1.10,
                'description' => 'Eco-friendly latex printing with superior outdoor durability',
                'icon' => 'fas fa-water',
                'active' => true,
            ],
        ];

        foreach ($technologies as $tech) {
            \App\Models\PrintingTechnology::firstOrCreate(
                ['name' => $tech['name']],
                $tech
            );
        }
    }
}
