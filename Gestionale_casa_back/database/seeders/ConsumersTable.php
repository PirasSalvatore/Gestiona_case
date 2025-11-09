<?php

namespace Database\Seeders;

use App\Models\Consumer;
use App\Models\Home;
use App\Models\User;
use Faker\Generator as Faker;
use Illuminate\Database\Seeder;

class ConsumersTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        $users = User::all();
        $homes = Home::all();

        for ($i = 0; $i < 20; $i++) {

            $newConsumers = new Consumer;

            $newConsumers->user_id = $users->random()->id;
            $newConsumers->home_id = $homes->random()->id;
            $newConsumers->name = $faker->word();
            $newConsumers->price = $faker->randomFloat(2, 10, 1000);
            $newConsumers->quantity = $faker->randomNumber();
            $newConsumers->deadline = $faker->date();

            $newConsumers->save();
        }

    }
}
