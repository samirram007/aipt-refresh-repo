<?php

use App\Modules\BaseModules\v1\Auth\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('api/v1/auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::post('logout', [AuthController::class, 'logout'])->middleware('auth:jwt');
    Route::post('refresh', [AuthController::class, 'refresh'])->middleware('auth:jwt');
    Route::get('me', [AuthController::class, 'me'])->middleware('auth:jwt');
    Route::post('change-password', [AuthController::class, 'changePassword'])->middleware('auth:jwt');
});
