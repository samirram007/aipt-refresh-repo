<?php

use App\Modules\TenantModules\v1\DocumentUser\Controllers\Api\DocumentUserController;
use Illuminate\Support\Facades\Route;

Route::middleware(['jwt.cookies'])->prefix('documents/{documentId}/users')->group(function () {
    Route::get('/', [DocumentUserController::class, 'index'])->middleware('permission:documents.view');
    Route::post('/', [DocumentUserController::class, 'store'])->middleware('permission:documents.share');
    Route::match(['put', 'patch'], '{userId}', [DocumentUserController::class, 'update'])->middleware('permission:documents.share');
    Route::delete('{userId}', [DocumentUserController::class, 'destroy'])->middleware('permission:documents.share');
});
