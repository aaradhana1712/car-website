<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarController as ApiCarController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CarTypeController;

// API Authentication Routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
    Route::get('/me', [AuthController::class, 'me'])->middleware('auth:sanctum');
});

// Public API Routes
Route::prefix('cars')->group(function () {
    Route::get('/', [ApiCarController::class, 'index']);
    Route::get('/search', [ApiCarController::class, 'search']);
    Route::get('/brands', [ApiCarController::class, 'getBrands']);
    Route::get('/categories', [ApiCarController::class, 'getCategories']);
    Route::get('/{id}', [ApiCarController::class, 'show']);
    Route::get('/seller/{sellerId}', [ApiCarController::class, 'getSellerCars']);
});

// Protected API Routes
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {  // Rate limiting: 60 requests/min
    Route::prefix('user')->group(function () {
        Route::get('/profile', [UserController::class, 'profile']);
        Route::put('/profile', [UserController::class, 'updateProfile']);
    });
    
    Route::prefix('cars')->group(function () {
        Route::post('/', [ApiCarController::class, 'store']);
        Route::put('/{id}', [ApiCarController::class, 'update']);
        Route::delete('/{id}', [ApiCarController::class, 'destroy']);
        Route::get('/my-cars', [ApiCarController::class, 'myCars']);
        Route::post('/{id}/images', [ApiCarController::class, 'uploadImages']);
    });
});
Route::get('/car-types', [CarTypeController::class, 'index']);