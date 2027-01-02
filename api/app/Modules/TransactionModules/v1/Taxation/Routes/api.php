<?php

use App\Modules\TransactionModules\v1\Taxation\Controllers\Api\TaxationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['jwt.cookies', 'audit.context'])->group(function () {
    Route::post('tax/calculate-gst', [TaxationController::class, 'calculateGst']);
    Route::post('tax/calculate-tds', [TaxationController::class, 'calculateTds']);

    Route::get('tax/registrations', [TaxationController::class, 'registrations']);
    Route::post('tax/registrations', [TaxationController::class, 'storeRegistration']);
    Route::match(['put', 'patch'], 'tax/registrations/{id}', [TaxationController::class, 'updateRegistration']);
    Route::delete('tax/registrations/{id}', [TaxationController::class, 'deleteRegistration']);

    Route::get('tax/hsn-sac', [TaxationController::class, 'hsnMasters']);
    Route::post('tax/hsn-sac', [TaxationController::class, 'storeHsnMaster']);
    Route::match(['put', 'patch'], 'tax/hsn-sac/{id}', [TaxationController::class, 'updateHsnMaster']);
    Route::delete('tax/hsn-sac/{id}', [TaxationController::class, 'destroyHsnMaster']);

    Route::get('tax/slabs', [TaxationController::class, 'slabs']);
    Route::post('tax/slabs', [TaxationController::class, 'storeSlab']);
    Route::match(['put', 'patch'], 'tax/slabs/{id}', [TaxationController::class, 'updateSlab']);
    Route::delete('tax/slabs/{id}', [TaxationController::class, 'destroySlab']);

    Route::get('tax/party-profiles', [TaxationController::class, 'partyProfiles']);
    Route::post('tax/party-profiles', [TaxationController::class, 'storePartyProfile']);
    Route::match(['put', 'patch'], 'tax/party-profiles/{id}', [TaxationController::class, 'updatePartyProfile']);
    Route::delete('tax/party-profiles/{id}', [TaxationController::class, 'destroyPartyProfile']);

    Route::get('tax/ledger-mappings', [TaxationController::class, 'ledgerMappings']);
    Route::post('tax/ledger-mappings', [TaxationController::class, 'storeLedgerMapping']);
    Route::delete('tax/ledger-mappings/{id}', [TaxationController::class, 'destroyLedgerMapping']);

    Route::get('tax/tds-tcs-sections', [TaxationController::class, 'tdsTcsSections']);
    Route::post('tax/tds-tcs-sections', [TaxationController::class, 'storeTdsTcsSection']);
    Route::match(['put', 'patch'], 'tax/tds-tcs-sections/{id}', [TaxationController::class, 'updateTdsTcsSection']);
    Route::delete('tax/tds-tcs-sections/{id}', [TaxationController::class, 'destroyTdsTcsSection']);

    Route::post('tax/vouchers/{voucherId}/einvoice', [TaxationController::class, 'saveEinvoice']);
    Route::post('tax/vouchers/{voucherId}/ewaybill', [TaxationController::class, 'saveEwaybill']);
    Route::get('tax/vouchers/{voucherId}/compliance', [TaxationController::class, 'compliance']);
});
