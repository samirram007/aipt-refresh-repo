<?php

use App\Modules\TenantModules\v1\Uqc\Controllers\Api\UqcController;
use Illuminate\Support\Facades\Route;

Route::apiResource('uqcs', UqcController::class)->middleware(['jwt.cookies']);
