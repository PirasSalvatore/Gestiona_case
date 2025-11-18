<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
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

        return response()->json($homeEnvironments);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(HomeEnvironment $homeEnvironment)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HomeEnvironment $homeEnvironment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HomeEnvironment $homeEnvironment)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HomeEnvironment $homeEnvironment)
    {
        $homeEnvironment->delete();
    }
}
