<?php

use App\Modules\BaseModules\v1\Post\Controllers\Api\PostController;
use Illuminate\Support\Facades\Route;

Route::apiResource('posts', PostController::class);
