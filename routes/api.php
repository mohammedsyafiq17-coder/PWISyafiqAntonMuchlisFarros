<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\GameApiController;

// 1. Endpoint sederhana untuk memastikan REST API berjalan
Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Laravel 12 PWI2 berhasil berjalan!',
    ], 200);
});

// 2. Endpoint CRUD REST API menggunakan Route::apiResource (Modul 13)
Route::apiResource('products', ProductApiController::class);
Route::apiResource('categories', CategoryApiController::class);

Route::post('/scores', [GameApiController::class, 'storeScore']);
Route::get('/player/progress', [GameApiController::class, 'playerProgress']);
Route::get('/leaderboard', [GameApiController::class, 'leaderboard']);
Route::get('/stories', [GameApiController::class, 'stories']);
