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
            ['name' => 'Gluten', 'code' => 'A1', 'description' => 'Glutenhaltige Getreide (Weizen, Roggen, Gerste, Hafer, Dinkel, Kamut)'],
            ['name' => 'Krebstiere', 'code' => 'A2', 'description' => 'Krebstiere und daraus gewonnene Erzeugnisse'],
            ['name' => 'Eier', 'code' => 'A3', 'description' => 'Eier und daraus gewonnene Erzeugnisse'],
            ['name' => 'Fisch', 'code' => 'A4', 'description' => 'Fisch und daraus gewonnene Erzeugnisse'],
            ['name' => 'Erdnüsse', 'code' => 'A5', 'description' => 'Erdnüsse und daraus gewonnene Erzeugnisse'],
            ['name' => 'Soja', 'code' => 'A6', 'description' => 'Sojabohnen und daraus gewonnene Erzeugnisse'],
            ['name' => 'Milch', 'code' => 'A7', 'description' => 'Milch und daraus gewonnene Erzeugnisse (einschließlich Laktose)'],
            ['name' => 'Schalenfrüchte', 'code' => 'A8', 'description' => 'Schalenfrüchte (Mandeln, Haselnüsse, Walnüsse, Cashewnüsse, Pekannüsse, Paranüsse, Pistazien, Macadamianüsse)'],
            ['name' => 'Sellerie', 'code' => 'A9', 'description' => 'Sellerie und daraus gewonnene Erzeugnisse'],
            ['name' => 'Senf', 'code' => 'A10', 'description' => 'Senf und daraus gewonnene Erzeugnisse'],
            ['name' => 'Sesam', 'code' => 'A11', 'description' => 'Sesamsamen und daraus gewonnene Erzeugnisse'],
            ['name' => 'Schwefeldioxid und Sulfite', 'code' => 'A12', 'description' => 'Schwefeldioxid und Sulfite in Konzentrationen von mehr als 10 mg/kg oder 10 mg/l'],
            ['name' => 'Lupinen', 'code' => 'A13', 'description' => 'Lupinen und daraus gewonnene Erzeugnisse'],
            ['name' => 'Weichtiere', 'code' => 'A14', 'description' => 'Weichtiere und daraus gewonnene Erzeugnisse'],
        ];

        foreach ($allergens as $allergen) {
            Allergen::create($allergen);
        }
    }
}

