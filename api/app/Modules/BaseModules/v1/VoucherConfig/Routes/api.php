<?php

use App\Modules\BaseModules\v1\VoucherConfig\Controllers\Api\VoucherConfigController;
use Illuminate\Support\Facades\Route;

Route::middleware('jwt.cookies')->prefix('voucher-config')->group(function () {
    Route::get('classifications', [VoucherConfigController::class, 'classifications']);

    Route::get('types', [VoucherConfigController::class, 'indexTypes']);
    Route::put('types/{typeId}/customization', [VoucherConfigController::class, 'customizeType']);
    Route::post('types/{typeId}/clone', [VoucherConfigController::class, 'cloneType']);
    Route::get('types/{typeId}/classes', [VoucherConfigController::class, 'indexClasses']);
    Route::post('types/{typeId}/classes', [VoucherConfigController::class, 'storeClass']);

    Route::get('classes/{classId}', [VoucherConfigController::class, 'showClass']);
    Route::put('classes/{classId}', [VoucherConfigController::class, 'updateClass']);
    Route::post('classes/{classId}/clone', [VoucherConfigController::class, 'cloneClass']);
    Route::delete('classes/{classId}', [VoucherConfigController::class, 'deleteClass']);
    Route::post('classes/{classId}/default', [VoucherConfigController::class, 'setDefaultClass']);

    Route::get('classes/{classId}/configuration', [VoucherConfigController::class, 'getConfiguration']);
    Route::put('classes/{classId}/configuration', [VoucherConfigController::class, 'saveConfiguration']);
    Route::get('classes/{classId}/versions', [VoucherConfigController::class, 'versions']);

    Route::post('versions/{versionId}/validate', [VoucherConfigController::class, 'validateVersion']);
    Route::post('versions/{versionId}/publish', [VoucherConfigController::class, 'publishVersion']);

    Route::get('entry-schema', [VoucherConfigController::class, 'entrySchema']);

    Route::get('classes/{classId}/numbering', [VoucherConfigController::class, 'getNumbering']);
    Route::put('classes/{classId}/numbering', [VoucherConfigController::class, 'updateNumbering']);
    Route::post('classes/{classId}/numbering-series', [VoucherConfigController::class, 'storeSeries']);
    Route::put('series/{seriesId}', [VoucherConfigController::class, 'updateSeries']);
    Route::get('series/{seriesId}/preview', [VoucherConfigController::class, 'previewSeries']);
    Route::post('series/{seriesId}/allocate', [VoucherConfigController::class, 'allocateSeries']);
    Route::get('series/{seriesId}/allocations', [VoucherConfigController::class, 'allocations']);
});
