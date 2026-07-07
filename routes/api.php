<?php

use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ReminderImunisasiController;

// Rute Publik (API)
Route::post('/login', [ApiAuthController::class, 'login']);
Route::post('/register', [ApiAuthController::class, 'register']);

// Rute Terproteksi (API)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::apiResource('reminders', ReminderImunisasiController::class);
});
