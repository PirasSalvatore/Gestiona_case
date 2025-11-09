<?php

namespace Database\Seeders;

use App\Models\Home;
use App\Models\User;
use Illuminate\Database\Seeder;

class HomeTenantTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::all();
        $homes = Home::all();

        foreach ($homes as $home) {
            $tenants = $users->random(rand(2, 4)); // Assegna da 2 a 4 inquilini casuali a ogni casa
            foreach ($tenants as $tenant) {
                $home->tenants()->attach($tenant->id);
            }
        }
    }
}
