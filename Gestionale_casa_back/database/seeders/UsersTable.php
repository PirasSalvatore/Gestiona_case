<?php

namespace Database\Seeders;

use App\Models\User;
use Faker\Generator as Faker;
use Illuminate\Database\Seeder;

class UsersTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        for ($i = 0; $i < 10; $i++) {
            $users = new User;

            $users['name'] = $faker->name();
            $users['email'] = $faker->safeEmail();
            $users['password'] = bcrypt('123456789');

            $users->save();
        }
    }
}
