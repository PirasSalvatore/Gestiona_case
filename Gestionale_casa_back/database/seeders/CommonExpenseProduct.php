<?php

namespace Database\Seeders;

use App\Models\CommonExpense;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CommonExpenseProduct extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $commonExpenses = CommonExpense::all();
        $products = Product::all();

        foreach ($commonExpenses as $commonExpense) {
            $commonExpense->products()->detach();

            $randomProducts = $products->random(rand(1, 5));
            $totalAmount = 0;

            foreach ($randomProducts as $product) {
                $quantity = rand(1, 5);

                $commonExpense->products()->attach($product->id, [
                    'quantity' => $quantity,
                ]);

                $totalAmount += $product->price * $quantity;
            }

            $commonExpense->update(['amount' => $totalAmount]);
        }
    }
}
