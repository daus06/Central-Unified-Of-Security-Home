<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ResidentApiController;
use App\Http\Controllers\Api\SecurityApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mobile API Routes – Central Security Home Android App
|--------------------------------------------------------------------------
| These routes are consumed by the Flutter mobile application.
| Authentication is handled by Laravel Sanctum tokens.
*/

// Public – Authentication
Route::post('/login', [AuthApiController::class, 'login']);

// Protected routes (requires valid Sanctum token)
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);

    // ── Resident ──────────────────────────────────────────────────
    Route::middleware('role:resident')->prefix('resident')->group(function () {
        Route::get('/dashboard',          [ResidentApiController::class, 'dashboard']);
        Route::get('/qr-passes',          [ResidentApiController::class, 'qrPasses']);
        Route::post('/visitors',          [ResidentApiController::class, 'registerVisitor']);
    });

    // ── Security ──────────────────────────────────────────────────
    Route::middleware('role:security')->prefix('security')->group(function () {
        Route::get('/dashboard',  [SecurityApiController::class, 'dashboard']);
        Route::post('/verify',    [SecurityApiController::class, 'verify']);
    });
});
