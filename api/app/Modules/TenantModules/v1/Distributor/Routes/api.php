<?php

use App\Modules\TenantModules\v1\Distributor\Controllers\Api\DistributorController;
use Illuminate\Support\Facades\Route;

Route::apiResource('distributors', DistributorController::class)->middleware(['jwt.cookies']);
