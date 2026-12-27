<?php

use App\Modules\BaseModules\v1\AccountNature\Controllers\Api\AccountNatureController;
use Illuminate\Support\Facades\Route;

Route::apiResource('account_natures', AccountNatureController::class)
    ->middleware('jwt.cookies');
