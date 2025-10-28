<?php

namespace Database\Seeders;

use App\Models\Canteen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CanteenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $canteens = [
            [
                'name' => 'Studentská jídelna Albertov',
                'location' => 'Albertov 7, Praha 2',
                'description' => 'Hlavní studentská jídelna v centru Prahy s kapacitou 500 míst.',
            ],
            [
                'name' => 'Menza Strahov',
                'location' => 'Vaníčkova 5, Praha 6',
                'description' => 'Největší studentská menza v ČR na kolejích Strahov.',
            ],
            [
                'name' => 'Jídelna Technická',
                'location' => 'Technická 12, Brno',
                'description' => 'Jídelna pro studenty VUT v Brně.',
            ],
            [
                'name' => 'Kantýna IT Park',
                'location' => 'IT Park, Brno',
                'description' => 'Moderní firemní kantýna pro IT firmy.',
            ],
            [
                'name' => 'Školní jídelna ZŠ Radlická',
                'location' => 'Radlická 115, Praha 5',
                'description' => 'Školní jídelna pro žáky základní školy.',
            ],
        ];

        foreach ($canteens as $canteen) {
            Canteen::create($canteen);
        }
    }
}
