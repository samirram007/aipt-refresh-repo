<?php

use App\Modules\CentralModule\v1\Currency\Controllers\Api\CurrencyController;
use Illuminate\Support\Facades\Route;

Route::apiResource('currencies', CurrencyController::class)->only(['index', 'show']);
Route::apiResource('currencies', CurrencyController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
