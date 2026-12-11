<?php

use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\DonationApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'nama' => 'API Masjid - Infaq',
        'versi' => '1.0',
        'endpoint' => [
            'GET /api',
            'POST /api/login',
            'POST /api/logout',
            'GET /api/user',
            'GET /api/donation-categories',
            'POST /api/donations',
            'GET /api/donations',
            'GET /api/donations/{donation}',
            'DELETE /api/donations/{donation}',
        ],
    ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
});

Route::post('/login', [ApiAuthController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [ApiAuthController::class, 'logout'])->middleware('auth:sanctum');

Route::get('/user', function (Request $request) {
    return response()->json(['data' => $request->user()]);
})->middleware('auth:sanctum');

Route::get('/donation-categories', [DonationApiController::class, 'categories']);
Route::post('/donations', [DonationApiController::class, 'store'])->middleware('throttle:10,1');

Route::middleware(['auth:sanctum', 'admin'])->group(function () {
    Route::get('/donations', [DonationApiController::class, 'index']);
    Route::get('/donations/{donation}', [DonationApiController::class, 'show']);
    Route::delete('/donations/{donation}', [DonationApiController::class, 'destroy']);
});
