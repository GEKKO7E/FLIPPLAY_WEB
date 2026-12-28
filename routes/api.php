<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    // Public: Register & Login tidak memerlukan token
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protected: Wajib login (auth:api) untuk melihat profil & logout
    Route::middleware('auth:api')->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);
    });
});

Route::apiResource('media', MediaController::class)->only(['index', 'show']);

Route::middleware('auth:api')->group(function () {

    Route::apiResource('users', UserController::class)->only(['index', 'show']);

    Route::prefix('users/{user}/collection')->group(function () {
        Route::get('/', [UserController::class, 'getCollection']);
        Route::post('/', [UserController::class, 'addToCollection']);
        Route::delete('/{media}', [UserController::class, 'removeFromCollection']);
    });

    Route::middleware('role:creator')->group(function () {
        // Proteksi endpoint write pada /api/media (POST, PUT/PATCH, DELETE)
        Route::apiResource('media', MediaController::class)->except(['index', 'show']);

        // Area khusus Creator Studio (/api/creator/media) untuk pengelolaan konten lengkap
        Route::prefix('creator')->name('creator.')->group(function () {
            Route::apiResource('media', MediaController::class);
        });
    });
});
