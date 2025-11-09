<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UsersTable::class,
            HomesTable::class,
            HomeEnvironmentsTable::class,
            HomesHomeEnvironmentsTable::class,
            CleaningShiftsTable::class,
            ProductsTable::class,
            CommonExpensesTable::class,
            CommonExpenseProduct::class,
            ConsumersTable::class,
            HomeTenantTable::class,
        ]);
    }
}
