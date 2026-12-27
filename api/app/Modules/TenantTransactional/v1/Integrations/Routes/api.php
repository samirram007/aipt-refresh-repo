<?php

use App\Modules\TenantTransactional\v1\Integrations\Controllers\Api\IntegrationController;
use Illuminate\Support\Facades\Route;

Route::post('api/v1/integrations/webhooks/erp', [IntegrationController::class, 'webhook']);

Route::middleware(['auth:jwt', 'context'])->prefix('api/v1/integrations/erp')->group(function () {
    Route::middleware('permission:erp.customers.manage')->group(function () {
        Route::get('customers', [IntegrationController::class, 'customers']);
        Route::post('customers', [IntegrationController::class, 'storeCustomer']);
    });

    Route::middleware('permission:erp.products.manage')->group(function () {
        Route::get('products', [IntegrationController::class, 'products']);
        Route::post('products', [IntegrationController::class, 'storeProduct']);
        Route::get('price-lists', [IntegrationController::class, 'priceLists']);
    });

    Route::get('inventory/availability', [IntegrationController::class, 'availability'])->middleware('permission:erp.inventory.view');
    Route::post('inventory', [IntegrationController::class, 'setInventory'])->middleware('permission:erp.products.manage');
    Route::post('fiscal-years', [IntegrationController::class, 'storeFiscalYear'])->middleware('permission:erp.customers.manage');

    Route::post('sales-orders', [IntegrationController::class, 'storeSalesOrder'])->middleware('permission:erp.sales_orders.create');
    Route::get('sales-orders/{id}', [IntegrationController::class, 'showSalesOrder'])->middleware('permission:erp.sales_orders.create');

    Route::post('invoices', [IntegrationController::class, 'storeInvoice'])->middleware('permission:erp.invoices.post');
    Route::get('invoices/{id}', [IntegrationController::class, 'showInvoice'])->middleware('permission:erp.invoices.view');

    Route::post('payments', [IntegrationController::class, 'storePayment'])->middleware('permission:erp.payments.manage');
    Route::post('payments/{id}/allocate', [IntegrationController::class, 'allocatePayment'])->middleware('permission:erp.payments.manage');
    Route::post('payments/{id}/reverse', [IntegrationController::class, 'reversePayment'])->middleware('permission:erp.payments.manage');
    Route::get('payments/{id}', [IntegrationController::class, 'showPayment'])->middleware('permission:erp.payments.view');

    Route::post('deliveries', [IntegrationController::class, 'storeDelivery'])->middleware('permission:erp.sales_orders.create');
    Route::post('deliveries/{id}/status', [IntegrationController::class, 'updateDelivery'])->middleware('permission:erp.sales_orders.create');
});
