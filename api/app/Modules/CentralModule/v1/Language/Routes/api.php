<?php

use App\Modules\CentralModule\v1\Language\Controllers\Api\LanguageController;
use Illuminate\Support\Facades\Route;

Route::apiResource('languages', LanguageController::class)->only(['index', 'show']);
Route::apiResource('languages', LanguageController::class)->only(['store', 'update', 'destroy'])
    ->middleware(['auth:platform', 'platform.writer']);
