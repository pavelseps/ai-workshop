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
            // Polévky
            ['name' => 'Hovězí vývar s nudlemi', 'description' => 'Tradiční český vývar z hovězích kostí.', 'price' => 25.00],
            ['name' => 'Gulášová polévka', 'description' => 'Hustá polévka s kousky masa a brambor.', 'price' => 30.00],
            ['name' => 'Kuřecí polévka s rýží', 'description' => 'Lehká polévka vhodná i pro děti.', 'price' => 28.00],

            // Hlavní jídla
            ['name' => 'Svíčková na smetaně', 'description' => 'Tradiční česká svíčková s knedlíky a brusinkami.', 'price' => 120.00],
            ['name' => 'Smažený řízek s bramborovým salátem', 'description' => 'Klasický vepřový nebo kuřecí řízek.', 'price' => 95.00],
            ['name' => 'Vepřo knedlo zelo', 'description' => 'Vepřová pečeně s knedlíky a zelím.', 'price' => 110.00],
            ['name' => 'Kuřecí prsíčka na paprice', 'description' => 'Kuřecí maso v krémové paprikové omáčce.', 'price' => 105.00],
            ['name' => 'Smažený sýr s hranolky', 'description' => 'Vegetariánská klasika s tatarskou omáčkou.', 'price' => 85.00],
            ['name' => 'Lasagne boloňské', 'description' => 'Italské těstoviny se masovou směsí a sýrem.', 'price' => 98.00],
            ['name' => 'Grilovaný losos s rýží', 'description' => 'Zdravé jídlo s grilovaným lososem a restovanou zeleninou.', 'price' => 145.00],
            ['name' => 'Těstoviny carbonara', 'description' => 'Špagety se slaninou a smetanovou omáčkou.', 'price' => 92.00],
            ['name' => 'Bramboračka', 'description' => 'Hustá bramborová polévka s houbami.', 'price' => 32.00],

            // Dezerty
            ['name' => 'Palačinky s marmeládou', 'description' => 'Domácí palačinky s jahodovou marmeládou.', 'price' => 45.00],
            ['name' => 'Jablečný závin', 'description' => 'Teplý závin se šlehačkou.', 'price' => 48.00],
            ['name' => 'Čokoládový brownies', 'description' => 'Bohatý čokoládový dezert.', 'price' => 52.00],

            // Saláty
            ['name' => 'Caesar salát s kuřecím masem', 'description' => 'Čerstvý salát s grilovaným kuřecím masem.', 'price' => 89.00],
            ['name' => 'Řecký salát', 'description' => 'Salát s fetou, olivami a čerstvou zeleninou.', 'price' => 75.00],
        ];

        foreach ($meals as $meal) {
            Meal::create($meal);
        }
    }
}
