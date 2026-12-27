<?php

use App\Modules\BaseModules\v1\Branch\Controllers\Api\BranchController;
use Illuminate\Support\Facades\Route;

Route::apiResource('branches', BranchController::class)->middleware(['jwt.cookies']);
