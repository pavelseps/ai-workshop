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
                'name' => 'Studenten-Mensa Albertov',
                'location' => 'Albertov 7, Prag 2',
                'description' => 'Hauptmensa für Studenten im Zentrum von Prag mit 500 Plätzen.',
            ],
            [
                'name' => 'Mensa Strahov',
                'location' => 'Vaníčkova 5, Prag 6',
                'description' => 'Größte Studenten-Mensa in der Tschechischen Republik im Wohnheim Strahov.',
            ],
            [
                'name' => 'Technische Mensa',
                'location' => 'Technická 12, Brünn',
                'description' => 'Mensa für Studenten der Technischen Universität Brünn.',
            ],
            [
                'name' => 'Kantine IT Park',
                'location' => 'IT Park, Brünn',
                'description' => 'Moderne Firmenkantine für IT-Unternehmen.',
            ],
            [
                'name' => 'Schulmensa Radlická-Grundschule',
                'location' => 'Radlická 115, Prag 5',
                'description' => 'Schulmensa für Grundschüler.',
            ],
        ];

        foreach ($canteens as $canteen) {
            Canteen::create($canteen);
        }
    }
}
