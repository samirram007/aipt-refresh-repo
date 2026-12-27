<?php

use App\Modules\BaseModules\v1\Address\Controllers\Api\AddressController;
use Illuminate\Support\Facades\Route;

Route::apiResource('addresses', AddressController::class)->middleware(['jwt.cookies']);
