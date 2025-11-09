<?php

namespace App\Http\Controllers;

use App\Models\HomeEnvironment;
use Illuminate\Http\Request;

class HomeEnvironmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $homeEnvironments = HomeEnvironment::all();

        return view('HomeEnvironments.index', compact('homeEnvironments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('HomeEnvironments.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();

        $newHomeEnvironment = new HomeEnvironment;

        $newHomeEnvironment->name = $data['name'];
        $newHomeEnvironment->acronym = $data['acronym'];
        $newHomeEnvironment->location = $data['location'];

        /* dd($newHomeEnvironment); */
        $newHomeEnvironment->save();

        return redirect()->route('home-environments.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(HomeEnvironment $homeEnvironment)
    {
        return view('HomeEnvironments.show', compact('homeEnvironment'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HomeEnvironment $homeEnvironment)
    {
        return view('HomeEnvironments.edit', compact('homeEnvironment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HomeEnvironment $homeEnvironment)
    {
        $data = $request->all();

        $homeEnvironment->name = $data['name'];
        $homeEnvironment->acronym = $data['acronym'];
        $homeEnvironment->location = $data['location'];

        $homeEnvironment->update();

        return redirect()->route('home-environments.show', $homeEnvironment);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HomeEnvironment $homeEnvironment)
    {
        $homeEnvironment->delete();

        return redirect()->route('home-environments.index');
    }
}
