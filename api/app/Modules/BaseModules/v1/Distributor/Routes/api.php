<?php

use App\Modules\BaseModules\v1\Distributor\Controllers\Api\DistributorController;
use Illuminate\Support\Facades\Route;

Route::apiResource('distributors', DistributorController::class)->middleware(['jwt.cookies']);
