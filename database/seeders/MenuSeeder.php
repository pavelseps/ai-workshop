<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Canteen;
use App\Models\Meal;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $canteens = Canteen::all();
        $meals = Meal::all();

        if ($canteens->isEmpty() || $meals->isEmpty()) {
            $this->command->warn('Nejprve je třeba spustit CanteenSeeder a MealSeeder!');
            return;
        }

        // Vytvoříme menu pro následujících 14 dní
        $startDate = Carbon::today();

        for ($day = 0; $day < 14; $day++) {
            $date = $startDate->copy()->addDays($day);

            // Pro každou jídelnu vytvoříme 2-3 jídla denně
            foreach ($canteens as $canteen) {
                $mealsCount = rand(2, 3);
                $selectedMeals = $meals->random($mealsCount);

                foreach ($selectedMeals as $meal) {
                    Menu::create([
                        'canteen_id' => $canteen->id,
                        'meal_id' => $meal->id,
                        'date' => $date,
                    ]);
                }
            }
        }
    }
}
