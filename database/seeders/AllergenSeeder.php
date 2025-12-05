<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Allergen;

class AllergenSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['number' => '1', 'description' => 'Obiloviny obsahující lepek'],
            ['number' => '2', 'description' => 'Korýši'],
            ['number' => '3', 'description' => 'Vejce'],
            ['number' => '4', 'description' => 'Ryby'],
            ['number' => '5', 'description' => 'Arašidy'],
            ['number' => '6', 'description' => 'Sója'],
            ['number' => '7', 'description' => 'Mléko'],
            ['number' => '8', 'description' => 'Skořápkové plody'],
            ['number' => '9', 'description' => 'Celer'],
            ['number' => '10', 'description' => 'Hořčice'],
            ['number' => '11', 'description' => 'Sezamová semena'],
            ['number' => '12', 'description' => 'Oxid siřičitý a siřičitany'],
            ['number' => '13', 'description' => 'Vlčí bob (lupina)'],
            ['number' => '14', 'description' => 'Měkkýši'],
        ];

        foreach ($items as $item) {
            Allergen::firstOrCreate(['number' => $item['number']], ['description' => $item['description']]);
        }
    }
}


