<?php

use App\Modules\CentralModule\v1\Country\Controllers\Api\CountryController;
use Illuminate\Support\Facades\Route;

Route::apiResource('countries', CountryController::class)->only(['index', 'show']);
Route::apiResource('countries', CountryController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
