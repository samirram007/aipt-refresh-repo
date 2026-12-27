<?php

use App\Modules\TenantModules\v1\Holiday\Controllers\Api\HolidayController;
use Illuminate\Support\Facades\Route;

Route::apiResource('holidays', HolidayController::class)->middleware(['jwt.cookies']);
