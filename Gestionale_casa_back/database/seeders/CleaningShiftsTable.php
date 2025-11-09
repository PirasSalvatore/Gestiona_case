<?php

namespace Database\Seeders;

use App\Models\CleaningShift;
use App\Models\Home;
use App\Models\HomeEnvironment;
use App\Models\User;
use Faker\Generator as Faker;
use Illuminate\Database\Seeder;

class CleaningShiftsTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        $users = User::all();
        $homeEnvironments = HomeEnvironment::all();
        $homes = Home::all();

        for ($i = 0; $i < 30; $i++) {
            $newCleaningShift = new CleaningShift;

            $newCleaningShift->home_environment_id = $homeEnvironments->random()->id;
            $newCleaningShift->user_id = $users->random()->id;
            $newCleaningShift->home_id = $homes->random()->id;
            $newCleaningShift->date_execution = $faker->dateTimeBetween('now', '+1 week');
            $newCleaningShift->deadline = $faker->dateTimeBetween('now', '+1 week');

            $newCleaningShift->save();
        }
    }
}
