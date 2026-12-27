<?php

use App\Modules\BaseModules\v1\DistributorBook\Controllers\Api\DistributorBookController;
use Illuminate\Support\Facades\Route;

Route::apiResource('distributor_books', DistributorBookController::class)
    ->except(['store', 'update', 'destroy'])
    ->middleware(['jwt.cookies']);
