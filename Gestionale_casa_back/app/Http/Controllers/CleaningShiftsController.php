<?php

namespace App\Http\Controllers;

use App\Models\CleaningShift;
use App\Models\HomeEnvironment;
use Illuminate\Http\Request;

class CleaningShiftsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cleaningShifts = CleaningShift::with(['homeEnvironment'])->where('user_id', auth()->id())->get();

        return view('CleaningShifts.index', compact('cleaningShifts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $homeEnvironments = HomeEnvironment::all();

        return view('CleaningShifts.create', compact('homeEnvironments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();

        $newCleaningShift = new CleaningShift;

        $newCleaningShift->user_id = $data['user_id'];
        $newCleaningShift->home_environment_id = $data['home_environment_id'];
        $newCleaningShift->deadline = $data['deadline'];

        $newCleaningShift->save();

        return redirect()->route('cleaning-shifts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(CleaningShift $cleaningShift)
    {
        return view('CleaningShifts.show', compact('cleaningShift'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CleaningShift $cleaningShift)
    {
        $homeEnvironments = HomeEnvironment::all();

        return view('CleaningShifts.edit', compact('cleaningShift', 'homeEnvironments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CleaningShift $cleaningShift)
    {
        $data = $request->all();

        $cleaningShift->user_id = $data['user_id'];
        $cleaningShift->home_environment_id = $data['home_environment_id'];
        $cleaningShift->date_execution = $data['date_execution'];
        $cleaningShift->deadline = $data['deadline'];

        $cleaningShift->update();

        return redirect()->route('cleaning-shifts.show', $cleaningShift);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CleaningShift $cleaningShift)
    {
        $cleaningShift->delete();

        return redirect()->route('cleaning-shifts.index');
    }
}
