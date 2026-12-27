<?php

use App\Modules\TenantModules\v1\StorageUnit\Controllers\Api\StorageUnitController;
use Illuminate\Support\Facades\Route;

Route::apiResource('storage_units', StorageUnitController::class)->middleware(['jwt.cookies']);
