<?php

use App\Modules\TransactionModules\v1\Distribution\Controllers\Api\DistributionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['jwt.cookies', 'audit.context'])->group(function () {
    Route::get('stock-items/{id}/batches', [DistributionController::class, 'batches']);
    Route::post('batches/auto-allocate', [DistributionController::class, 'autoAllocate']);
    Route::get('inventory/batches', [DistributionController::class, 'expiryDashboard']);
    Route::get('item-batches', [DistributionController::class, 'itemBatches']);
    Route::post('item-batches', [DistributionController::class, 'storeItemBatch']);
    Route::put('item-batches/{id}', [DistributionController::class, 'updateItemBatch']);

    Route::post('pricing/calculate-line', [DistributionController::class, 'calculateLine']);
    Route::get('price-lists', [DistributionController::class, 'priceLists']);
    Route::post('price-lists', [DistributionController::class, 'storePriceList']);
    Route::put('price-lists/{id}', [DistributionController::class, 'updatePriceList']);
    Route::get('price-list-items', [DistributionController::class, 'priceListItems']);
    Route::post('price-list-items', [DistributionController::class, 'storePriceListItem']);
    Route::put('price-list-items/{id}', [DistributionController::class, 'updatePriceListItem']);

    Route::get('trade-schemes', [DistributionController::class, 'tradeSchemes']);
    Route::post('trade-schemes', [DistributionController::class, 'storeTradeScheme']);
    Route::put('trade-schemes/{id}', [DistributionController::class, 'updateTradeScheme']);
    Route::post('trade-schemes/{id}/rules', [DistributionController::class, 'storeTradeSchemeRule']);

    Route::get('territories', [DistributionController::class, 'territories']);
    Route::post('territories', [DistributionController::class, 'storeTerritory']);
    Route::get('salespersons', [DistributionController::class, 'salespersons']);
    Route::post('salespersons', [DistributionController::class, 'storeSalesperson']);

    Route::get('party-distribution-profiles', [DistributionController::class, 'partyProfiles']);
    Route::post('party-distribution-profiles', [DistributionController::class, 'storePartyProfile']);
    Route::put('party-distribution-profiles/{id}', [DistributionController::class, 'updatePartyProfile']);

    Route::get('vouchers/pending-fulfillment', [DistributionController::class, 'pendingFulfillment']);
    Route::post('vouchers/{targetVoucherId}/fulfill', [DistributionController::class, 'recordFulfillment']);
    Route::post('credit/check', [DistributionController::class, 'checkCredit']);
});
