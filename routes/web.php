<?php

use App\Http\Controllers\QueueController;
use Illuminate\Support\Facades\Route;

Route::get('/', [QueueController::class, 'index'])->name('home');

Route::prefix('api')->group(function () {
    Route::post('/login', [QueueController::class, 'checkLogin']);
    Route::post('/register', [QueueController::class, 'registerUser']);
    Route::get('/latest-number', [QueueController::class, 'getLatestNumber']);
    Route::get('/dashboard', [QueueController::class, 'getDashboardData']);
    Route::post('/next-queue', [QueueController::class, 'nextQueue']);
    Route::post('/clear-data', [QueueController::class, 'clearUserData']);
});
