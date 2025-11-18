<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Aws\S3\S3Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected function userComplete(User $user): User
    {
        $s3 = new S3Client([
            'version' => 'latest',
            'region' => 'eu-north-1',
            'credentials' => [
                'key' => getenv('AWS_ACCESS_KEY_ID'),
                'secret' => getenv('AWS_SECRET_ACCESS_KEY'),
            ],
        ]);

        $user->load([
            'homes' => fn ($query) => $query->withCount('tenants'),
        ]);

        foreach ($user['homes'] as &$home) {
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

        return $user;
    }

    /**
     * Registrazione di un nuovo utente
     */
    public function register(Request $request)
    {

        Log::channel('stderr')->info('register payload', $request->all());

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json([
            'message' => 'User registered successfully.',
            'user' => $user,
        ], 201);
    }

    /**
     * Login e generazione cookie di sessione Sanctum
     */
    public function login(Request $request)
    {
        // Log::channel('stderr')->info('login payload', $request->all());

        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => ['Nessun utente trovato con questa email.'],
            ]);
        }

        if (! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => ['La password non è corretta.'],
            ]);
        }

        $user = $this->userComplete($user);

        // autentica l’utente
        Auth::login($user);
        // uso Sanctum con SPA: cookie-based auth
        $request->session()->regenerate();

        return response()->json([
            'message' => 'Login effettuato con successo.',
            'user' => $user,
        ]);
    }

    /**
     * Ritorna i dati dell’utente autenticato
     */
    public function me(Request $request)
    {
        $user = $this->userComplete($request->user());

        return response()->json($user);
    }

    /**
     * Logout utente autenticato
     */
    public function logout(Request $request)
    {
        // invalida la sessione Sanctum
        Auth::logout();

        // se usi cookie-based (SPA) puoi anche invalidare la sessione:
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logout effettuato con successo.',
            'status' => 200,
        ]);
    }
}
