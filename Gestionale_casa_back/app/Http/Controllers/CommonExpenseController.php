<?php

namespace App\Http\Controllers;

use App\Models\CommonExpense;
use App\Models\Product;
use Illuminate\Http\Request;

class CommonExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $commonExpenses = CommonExpense::with('products')->with('user')->get();

        return view('CommonExpenses.index', compact('commonExpenses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();

        return view('CommonExpenses.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();

        $newCommonExpense = new CommonExpense;

        // dd($data);
        /* "user" => "Cristo"
            "purchase_date" => "2025-10-09"
            "products" => array:5 [▼
                1 => array:3 [▼
                "selected" => "on"
                "quantity" => "5"
                "price" => "2.99"
                ] */

        $newCommonExpense->user_id = $data['user_id'];
        $newCommonExpense->purchase_date = $data['purchase_date'];
        $newCommonExpense->save();

        $totalAmount = 0;

        if (! empty($data['products'])) {
            foreach ($data['products'] as $productId => $productData) {
                if (! empty($productData['selected'])) {
                    $quantity = (int) ($productData['quantity'] ?? 1);
                    $price = (float) ($productData['price'] ?? 0);

                    $newCommonExpense->products()->attach($productId, [
                        'quantity' => $quantity,
                    ]);

                    $totalAmount += $quantity * $price;
                }
            }
        }

        $newCommonExpense->amount = $totalAmount;

        $newCommonExpense->update(['amount' => $totalAmount]);

        return redirect()->route('common-expenses.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(CommonExpense $commonExpense)
    {
        $commonExpense->load('products');

        return view('CommonExpenses.show', compact('commonExpense'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CommonExpense $commonExpense)
    {
        $products = Product::all();
        $commonExpense->load('products');

        return view('CommonExpenses.edit', compact('products', 'commonExpense'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CommonExpense $commonExpense)
    {
        $data = $request->all();
        $products = [];

        $commonExpense->user_id = $data['user_id'];
        $commonExpense->purchase_date = $data['purchase_date'];

        $commonExpense->save();

        $totalAmount = 0;

        if (! empty($data['products'])) {

            foreach ($data['products'] as $productId => $productData) {
                if (! empty($productData['selected'])) {
                    $quantity = (int) ($productData['quantity'] ?? 0);
                    $price = (float) ($productData['price'] ?? 0);
                    $products[$productId] = ['quantity' => $quantity];
                    $totalAmount += $quantity * $price;
                }
            }
        }

        $commonExpense->products()->sync($products);

        $commonExpense->amount = $totalAmount;

        $commonExpense->update(['amount' => $totalAmount]);

        return redirect()->route('common-expenses.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CommonExpense $commonExpense)
    {
        $commonExpense->products()->detach();
        $commonExpense->delete();

        return redirect()->route('common-expenses.index');
    }
}
