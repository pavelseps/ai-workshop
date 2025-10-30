<?php

namespace Database\Seeders;

use App\Models\Allergen;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AllergenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allergens = [
            ['name' => 'Lepek', 'description' => 'Obiloviny obsahující lepek (pšenice, žito, ječmen, oves, špalda).'],
            ['name' => 'Korýši', 'description' => 'Korýši a výrobky z nich (krevety, humři, krabi).'],
            ['name' => 'Vejce', 'description' => 'Vejce a výrobky z nich.'],
            ['name' => 'Ryby', 'description' => 'Ryby a výrobky z nich.'],
            ['name' => 'Arašídy', 'description' => 'Arašídy a výrobky z nich.'],
            ['name' => 'Sója', 'description' => 'Sójové boby a výrobky z nich.'],
            ['name' => 'Mléko', 'description' => 'Mléko a výrobky z něj včetně laktózy.'],
            ['name' => 'Skořápkové plody', 'description' => 'Ořechy jako mandle, lískové ořechy, vlašské ořechy, kešu, pekanové ořechy, para ořechy, pistácie, makadamie.'],
            ['name' => 'Celer', 'description' => 'Celer a výrobky z něj.'],
            ['name' => 'Hořčice', 'description' => 'Hořčice a výrobky z ní.'],
            ['name' => 'Sezamová semena', 'description' => 'Sezamová semena a výrobky z nich.'],
            ['name' => 'Oxid siřičitý a siřičitany', 'description' => 'Oxid siřičitý a siřičitany v koncentracích vyšších než 10 mg/kg nebo 10 mg/litr.'],
            ['name' => 'Vlčí bob', 'description' => 'Vlčí bob (lupina) a výrobky z něj.'],
            ['name' => 'Měkkýši', 'description' => 'Měkkýši a výrobky z nich (šneci, slávky, ústřice, chobotnice).'],
        ];

        foreach ($allergens as $allergen) {
            Allergen::create($allergen);
        }
    }
}
