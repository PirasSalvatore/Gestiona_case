<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\CleaningShiftsController;
use App\Http\Controllers\CommonExpenseController;
use App\Http\Controllers\ConsumerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HomeEnvironmentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

/* Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('home-environments', HomeEnvironmentController::class)->middleware('auth');
Route::resource('cleaning-shifts', CleaningShiftsController::class)->middleware('auth');
Route::resource('products', ProductController::class)->middleware('auth');
Route::resource('common-expenses', CommonExpenseController::class)->middleware('auth');
Route::resource('consumers', ConsumerController::class)->middleware('auth');
Route::resource('homes', HomeController::class)->middleware('auth'); */

/* require __DIR__.'/auth.php'; */
