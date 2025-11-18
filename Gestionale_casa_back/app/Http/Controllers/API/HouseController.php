<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Home;
use Aws\S3\S3Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HouseController extends Controller
{
    /**
     * Protected user ID property.
     */
    protected ?int $userId = null;

    /**
     * Construct the controller instance.
     */
    protected function initUser(): void
    {
        $this->userId = Auth::id();
    }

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

    public function index()
    {
        $this->initUser();

        $s3 = new S3Client([
            'version' => 'latest',
            'region' => 'eu-north-1',
            'credentials' => [
                'key' => getenv('AWS_ACCESS_KEY_ID'),
                'secret' => getenv('AWS_SECRET_ACCESS_KEY'),
            ],
        ]);

        /* Log::channel('stderr')->info('Fetching houses for user', ['user_id' => $this->userId]);
        Log::info('Fetching houses for user', ['user_id' => $this->userId]); */

        $houses = Home::where('owner_id', $this->userId)
            ->orWhereHas('tenants', fn ($q) => $q->where('home_tenant.user_id', $this->userId))
            ->get();

        foreach ($houses as $home) {
            if (empty($home['image_url'])) {
                $home['signed_image_url'] = null;

                continue;
            }

            $parsed = parse_url($home['image_url']);

            if (empty($parsed['path'])) {
                $home['signed_image_url'] = null;

                continue;
            }

            $key = ltrim($parsed['path'], '/');

            $cmd = $s3->getCommand('GetObject', [
                'Bucket' => 'gesanal-s3-bucket',
                'Key' => $key,
            ]);

            $request = $s3->createPresignedRequest($cmd, '+10 minutes');
            $home['signed_image_url'] = (string) $request->getUri();
        }

        // Log::channel('stderr')->info('Retrieved houses', ['houses' => $houses]);

        return response()->json($houses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->all();

        Log::channel('stderr')->info('home', $data);

        // Logic to store house data
        $newHome = new Home;
        $newHome->name = $data['name'];
        $newHome->address = $data['address'];
        $newHome->owner_id = $data['owner_id'];
        $newHome->image_url = $data['img'];

        $newHome->save();

        if ($data['home_environments']) {
            $newHome->homeEnvironments()->attach($data['home_environments']);
        }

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
        /* Log::channel('stderr')->info('Retrieved home', ['home' => $home]); */
        $s3 = new S3Client([
            'version' => 'latest',
            'region' => 'eu-north-1',
            'credentials' => [
                'key' => getenv('AWS_ACCESS_KEY_ID'),
                'secret' => getenv('AWS_SECRET_ACCESS_KEY'),
            ],
        ]);

        $home->load('homeEnvironments', 'tenants', 'consumers', 'commonExpenses', 'cleaningShifts');

        if (empty($home['image_url'])) {
            $home['signed_image_url'] = null;

        } else {
            $parsed = parse_url($home['image_url']);

            if (empty($parsed['path'])) {
                $home['signed_image_url'] = null;

            } else {
                $key = ltrim($parsed['path'], '/');

                $cmd = $s3->getCommand('GetObject', [
                    'Bucket' => 'gesanal-s3-bucket',
                    'Key' => $key,
                ]);

                $request = $s3->createPresignedRequest($cmd, '+10 minutes');
                $home['signed_image_url'] = (string) $request->getUri();
            }

        }

        if (! $home) {
            return response()->json([
                'status' => 404,
                'message' => 'House not found',
            ], 404);
        }

        return response()->json($home);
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
