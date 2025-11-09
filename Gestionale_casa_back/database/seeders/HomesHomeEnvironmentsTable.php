<?php

namespace Database\Seeders;

use App\Models\Home;
use App\Models\HomeEnvironment;
use Illuminate\Database\Seeder;

class HomesHomeEnvironmentsTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $homeEnvironments = HomeEnvironment::all();
        $homes = Home::all();

        foreach ($homes as $home) {
            // Seleziona casualmente 1-4 ambienti per ogni casa
            $randomEnvironments = $homeEnvironments->random(rand(1, 4))->pluck('id')->toArray();
            $home->homeEnvironments()->attach($randomEnvironments);
        }
    }
}
