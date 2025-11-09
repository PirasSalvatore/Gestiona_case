<?php

namespace App\Http\Controllers;

use App\Models\Home;
use App\Models\HomeEnvironment;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $homes = Home::with([
            'commonExpenses.products',
            'cleaningShifts.homeEnvironment',
            'consumers',
            'homeEnvironments',
            'user',
        ])->orderby('owner_id', 'asc')->get();

        return view('Homes.index', compact('homes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $homeEnvironments = HomeEnvironment::all();

        return view('Homes.create', compact('homeEnvironments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();

        // dd($data);

        $newHome = new Home;

        $newHome->owner_id = $data['owner_id'];
        $newHome->name = $data['name'];
        $newHome->address = $data['address'];

        $newHome->save();

        if (isset($data['home_environments'])) {
            $newHome->homeEnvironments()->attach($data['home_environments']);
        }

        return redirect()->route('homes.show', $newHome->id);

    }

    /**
     * Display the specified resource.
     */
    public function show(Home $home)
    {
        $newhome = Home::with([
            'commonExpenses.products',
            'cleaningShifts.homeEnvironment',
            'consumers',
            'homeEnvironments',
            'user',
        ])->find($home->id);

        return view('Homes.show', compact('newhome'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Home $home)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Home $home)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Home $home)
    {
        $home->delete();

        return redirect()->route('homes.index');
    }
}
