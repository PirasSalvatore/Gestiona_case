<?php

namespace Database\Seeders;

use App\Models\CommonExpense;
use App\Models\Home;
use App\Models\User;
use Faker\Generator as Faker;
use Illuminate\Database\Seeder;

class CommonExpensesTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        $users = User::all();
        $homes = Home::all();

        for ($i = 0; $i < 30; $i++) {
            $newExpense = new CommonExpense;

            $newExpense->user_id = $users->random()->id;
            $newExpense->home_id = $homes->random()->id;
            $newExpense->purchase_date = $faker->dateTimeBetween('-1 month', 'now');

            $newExpense->save();
        }
    }
}
