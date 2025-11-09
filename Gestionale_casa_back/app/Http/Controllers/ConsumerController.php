<?php

namespace App\Http\Controllers;

use App\Models\Consumer;
use Illuminate\Http\Request;

class ConsumerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $consumers = Consumer::all();

        return view('Consumers.index', compact('consumers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Consumers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();

        $newConsumers = new Consumer;

        $newConsumers->user_id = $data['user_id'];
        $newConsumers->name = $data['name'];
        $newConsumers->price = $data['price'];
        $newConsumers->quantity = $data['quantity'];
        $newConsumers->deadline = $data['deadline'];

        $newConsumers->save();

        return redirect()->route('consumers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Consumer $consumer)
    {
        return view('Consumers.show', compact('consumer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Consumer $consumer)
    {
        return view('Consumers.edit', compact('consumer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Consumer $consumer)
    {
        $data = $request->all();

        $consumer->user_id = $data['user_id'];
        $consumer->name = $data['name'];
        $consumer->price = $data['price'];
        $consumer->quantity = $data['quantity'];
        $consumer->deadline = $data['deadline'];

        $consumer->update();

        return redirect()->route('consumers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consumer $consumer)
    {
        $consumer->delete();

        return redirect()->route('consumers.index');
    }
}
