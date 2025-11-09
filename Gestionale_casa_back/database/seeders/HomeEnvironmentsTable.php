<?php

namespace Database\Seeders;

use App\Models\HomeEnvironment;
use Illuminate\Database\Seeder;

class HomeEnvironmentsTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $homeEnvironments = config('homeEnvironments');

        foreach ($homeEnvironments as $env) {
            $newHomeEnv = new HomeEnvironment;

            $newHomeEnv->name = $env;
            $newHomeEnv->acronym = substr($env, 0, 3);

            $newHomeEnv->save();
        }
    }
}
