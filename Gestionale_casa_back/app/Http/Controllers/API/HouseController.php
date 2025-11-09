<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HouseController extends Controller
{
    /**
     * Sign a file upload request to S3.
     */
    public function signUpload(Request $request)
    {

        // Log::channel('stderr')->info('signUpload payload', $request->all());

        $validated = $request->validate([
            'filename' => ['required', 'string'],
            'content_type' => ['required', 'string', Rule::in(['image/jpeg', 'image/png', 'image/webp'])],
        ]);

        $path = 'homes/'.Str::uuid().'_'.$validated['filename'];

        $url = Storage::disk('s3')->temporaryUploadUrl($path, now()->addMinutes(5), ['Content-Type' => $validated['content_type']]);

        // Log::channel('stderr')->info('Generated upload URL', ['url' => $url]);

        return response()->json([
            'upload_url' => $url,
            'public_url' => Storage::disk('s3')->url($path),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();
        // Logic to store house data
        $newHome = new Home;
        $newHome->name = $data['name'];
        $newHome->address = $data['address'];
        $newHome->owner_id = $data['owner_id'];
        $newHome->image_url = $data['img'];

        $newHome->save();

        return response()->json([
            'message' => 'House created successfully',
            'house' => $newHome,
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Home $home)
    {
        //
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

        return response()->json([
            'status' => 200,
            'message' => 'House deleted successfully',
        ]);
    }
}
