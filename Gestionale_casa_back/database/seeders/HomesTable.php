<?php

namespace Database\Seeders;

use App\Models\Home;
use App\Models\User;
use Faker\Generator as Faker;
use Illuminate\Database\Seeder;

class HomesTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        for ($i = 0; $i < 10; $i++) {
            $newHome = new Home;
            $newHome->fill([
                'name' => 'casa '.$faker->company,
                'address' => $faker->address,
            ]);

            $newHome->owner_id = $faker->numberBetween(1, count(User::all()));

            $newHome->save();
        }
    }
}
