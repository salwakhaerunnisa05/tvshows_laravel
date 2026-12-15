<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TvShowController;

// Route Auth Publik
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Semua Route TV Shows wajib login (auth:sanctum) agar data terpisah per akun
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/tv-shows', [TvShowController::class, 'index']);
    Route::post('/tv-shows', [TvShowController::class, 'store']);
    Route::get('/tv-shows/{id}', [TvShowController::class, 'show']);
    Route::put('/tv-shows/{id}', [TvShowController::class, 'update']);
    Route::delete('/tv-shows/{id}', [TvShowController::class, 'destroy']);
});