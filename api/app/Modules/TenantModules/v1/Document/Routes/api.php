<?php

use App\Modules\TenantModules\v1\Document\Controllers\Api\DocumentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['jwt.cookies'])->prefix('documents')->group(function () {
    Route::get('meta', [DocumentController::class, 'meta'])->middleware('permission:documents.view');
    Route::get('shareable-users', [DocumentController::class, 'shareableUsers'])->middleware('permission:documents.share');
    Route::get('/', [DocumentController::class, 'index'])->middleware('permission:documents.view');
    Route::post('/', [DocumentController::class, 'store'])->middleware('permission:documents.create');
    Route::get('{documentId}', [DocumentController::class, 'show'])->middleware('permission:documents.view');
    Route::match(['put', 'patch'], '{documentId}', [DocumentController::class, 'update'])->middleware('permission:documents.update');
    Route::delete('{documentId}', [DocumentController::class, 'destroy'])->middleware('permission:documents.delete');
    Route::post('{documentId}/file', [DocumentController::class, 'uploadFile'])->middleware('permission:documents.update');
    Route::get('{documentId}/download', [DocumentController::class, 'download'])->middleware('permission:documents.download');
    Route::patch('{documentId}/status', [DocumentController::class, 'changeStatus'])->middleware('permission:documents.update');
});
