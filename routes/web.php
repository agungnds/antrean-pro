<?php

use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QueueController::class, 'index'])->name('home');

Route::prefix('api')->group(function () {
    Route::post('/login', [QueueController::class, 'checkLogin'])->middleware('throttle:10,1');
    Route::post('/register', [QueueController::class, 'registerUser'])->middleware('throttle:5,1');
    Route::get('/dashboard', [QueueController::class, 'getDashboardData'])->middleware('throttle:60,1');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [QueueController::class, 'logout']);
        Route::get('/latest-number', [QueueController::class, 'getLatestNumber']);
        Route::post('/next-queue', [QueueController::class, 'nextQueue'])->middleware('throttle:60,1');
        Route::post('/clear-data', [QueueController::class, 'clearUserData'])->middleware('throttle:10,1');
    });
});
