<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductsTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Detersivo per piatti',
                'price' => 2.99],
            ['name' => 'Candeggina',
                'price' => 1.99],
            ['name' => 'Detersivo multiuso',
                'price' => 3.49],
            ['name' => 'Spugne',
                'price' => 1.49],
            ['name' => 'Guanti di gomma',
                'price' => 2.49],
            ['name' => 'Sacchetti per la spazzatura',
                'price' => 3.99],
            ['name' => 'Carta igienica',
                'price' => 4.99],
            ['name' => 'Asciugatutto',
                'price' => 5.49],
            ['name' => 'Detergente per vetri',
                'price' => 3.99],
            ['name' => 'Sale',
                'price' => 1.49],
            ['name' => 'Zucchero',
                'price' => 1.99],
        ];

        foreach ($products as $product) {
            $newProduct = new Product;

            $newProduct->name = $product['name'];
            $newProduct->price = $product['price'];

            $newProduct->save();
        }
    }
}
