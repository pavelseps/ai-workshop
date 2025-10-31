<?php

namespace Database\Seeders;

use App\Models\Allergen;
use Illuminate\Database\Seeder;

class AllergenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $allergens = [
            'Cereals containing gluten',
            'Crustaceans',
            'Eggs',
            'Fish',
            'Peanuts',
            'Soybeans',
            'Milk (lactose)',
            'Tree nuts',
            'Celery',
            'Mustard',
            'Sesame seeds',
            'Sulphites',
            'Lupin',
            'Molluscs',
        ];

        foreach ($allergens as $allergen) {
            Allergen::create(['name' => $allergen]);
        }
    }
}
