<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\HomeEnvironmentController;
use App\Http\Controllers\API\HouseController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    //  utente attualmente autenticato
    Route::get('/me', [AuthController::class, 'me']);

    //  logout
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    //  House routes
    Route::post('/houses/sign-upload', [HouseController::class, 'signUpload']);
    Route::post('/houses', [HouseController::class, 'store']);
    Route::get('/houses', [HouseController::class, 'index']);
    Route::get('/houses/{home}', [HouseController::class, 'show']);

    // home Environment routes
    Route::get('/home-environments', [HomeEnvironmentController::class, 'index']);

    // risorse protette
    /* Route::get('/houses', function (Request $request) {
        return response()->json([
            'message' => 'Accesso riuscito! Ecco le case dell’utente autenticato.',
            'user' => $request->user(),
        ]);
    }); */
});
