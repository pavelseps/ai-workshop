<?php

namespace Database\Seeders;

use App\Models\Meal;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MealSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $meals = [
            // Suppen
            ['name' => 'Rinderbrühe mit Nudeln', 'description' => 'Traditionelle tschechische Brühe aus Rinderknochen.', 'price' => 25.00],
            ['name' => 'Gulaschsuppe', 'description' => 'Dicke Suppe mit Fleischstücken und Kartoffeln.', 'price' => 30.00],
            ['name' => 'Hühnersuppe mit Reis', 'description' => 'Leichte Suppe, auch für Kinder geeignet.', 'price' => 28.00],

            // Hauptgerichte
            ['name' => 'Lendenbraten in Sahnesoße', 'description' => 'Traditioneller tschechischer Lendenbraten mit Knödeln und Preiselbeeren.', 'price' => 120.00],
            ['name' => 'Gebratenes Schnitzel mit Kartoffelsalat', 'description' => 'Klassisches Schweine- oder Hühnerschnitzel.', 'price' => 95.00],
            ['name' => 'Schweinebraten mit Knödeln und Kraut', 'description' => 'Schweinebraten mit Knödeln und Sauerkraut.', 'price' => 110.00],
            ['name' => 'Hühnerbrust in Paprikasoße', 'description' => 'Hühnerfleisch in cremiger Paprikasoße.', 'price' => 105.00],
            ['name' => 'Gebratener Käse mit Pommes', 'description' => 'Vegetarischer Klassiker mit Tartarsoße.', 'price' => 85.00],
            ['name' => 'Lasagne Bolognese', 'description' => 'Italienische Nudeln mit Hackfleischmischung und Käse.', 'price' => 98.00],
            ['name' => 'Gegrillter Lachs mit Reis', 'description' => 'Gesundes Gericht mit gegrilltem Lachs und gedünstetem Gemüse.', 'price' => 145.00],
            ['name' => 'Pasta Carbonara', 'description' => 'Spaghetti mit Speck und Sahnesoße.', 'price' => 92.00],
            ['name' => 'Kartoffelsuppe', 'description' => 'Dicke Kartoffelsuppe mit Pilzen.', 'price' => 32.00],

            // Desserts
            ['name' => 'Pfannkuchen mit Marmelade', 'description' => 'Hausgemachte Pfannkuchen mit Erdbeermarmelade.', 'price' => 45.00],
            ['name' => 'Apfelstrudel', 'description' => 'Warmer Strudel mit Schlagsahne.', 'price' => 48.00],
            ['name' => 'Schokoladen-Brownies', 'description' => 'Reichhaltiges Schokoladendessert.', 'price' => 52.00],

            // Salate
            ['name' => 'Caesar-Salat mit Hühnchen', 'description' => 'Frischer Salat mit gegrilltem Hühnerfleisch.', 'price' => 89.00],
            ['name' => 'Griechischer Salat', 'description' => 'Salat mit Feta, Oliven und frischem Gemüse.', 'price' => 75.00],
        ];

        foreach ($meals as $meal) {
            Meal::create($meal);
        }
    }
}
