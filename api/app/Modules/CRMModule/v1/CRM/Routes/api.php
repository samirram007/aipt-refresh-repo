<?php

use App\Modules\CRMModule\v1\CRM\Controllers\Api\ActivityController;
use App\Modules\CRMModule\v1\CRM\Controllers\Api\ContactController;
use App\Modules\CRMModule\v1\CRM\Controllers\Api\LeadController;
use App\Modules\CRMModule\v1\CRM\Controllers\Api\OpportunityController;
use App\Modules\CRMModule\v1\CRM\Controllers\Api\QuotationController;
use App\Modules\CRMModule\v1\CRM\Controllers\Api\TimelineController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:jwt', 'context', 'module:crm'])->prefix('api/v1/crm')->group(function () {
    Route::get('leads', [LeadController::class, 'index'])->middleware('permission:crm.leads.view');
    Route::post('leads', [LeadController::class, 'store'])->middleware('permission:crm.leads.create');
    Route::get('leads/{id}', [LeadController::class, 'show'])->middleware('permission:crm.leads.view');
    Route::patch('leads/{id}', [LeadController::class, 'update'])->middleware('permission:crm.leads.update');
    Route::put('leads/{id}', [LeadController::class, 'update'])->middleware('permission:crm.leads.update');
    Route::post('leads/{id}/qualify', [LeadController::class, 'qualify'])->middleware('permission:crm.leads.update');
    Route::post('leads/{id}/convert', [LeadController::class, 'convert'])->middleware('permission:crm.leads.convert');
    Route::delete('leads/{id}', [LeadController::class, 'destroy'])->middleware('permission:crm.leads.update');

    Route::get('contacts', [ContactController::class, 'index'])->middleware('permission:crm.contacts.manage');
    Route::post('contacts', [ContactController::class, 'store'])->middleware('permission:crm.contacts.manage');
    Route::get('contacts/{id}', [ContactController::class, 'show'])->middleware('permission:crm.contacts.manage');
    Route::match(['put', 'patch'], 'contacts/{id}', [ContactController::class, 'update'])->middleware('permission:crm.contacts.manage');
    Route::delete('contacts/{id}', [ContactController::class, 'destroy'])->middleware('permission:crm.contacts.manage');

    Route::get('opportunities', [OpportunityController::class, 'index'])->middleware('permission:crm.opportunities.manage');
    Route::post('opportunities', [OpportunityController::class, 'store'])->middleware('permission:crm.opportunities.manage');
    Route::get('opportunities/{id}', [OpportunityController::class, 'show'])->middleware('permission:crm.opportunities.manage');
    Route::match(['put', 'patch'], 'opportunities/{id}', [OpportunityController::class, 'update'])->middleware('permission:crm.opportunities.manage');
    Route::post('opportunities/{id}/qualify', [OpportunityController::class, 'qualify'])->middleware('permission:crm.opportunities.manage');
    Route::post('opportunities/{id}/submit-order', [OpportunityController::class, 'submitOrder'])->middleware(['permission:crm.opportunities.manage', 'permission:erp.sales_orders.create']);
    Route::delete('opportunities/{id}', [OpportunityController::class, 'destroy'])->middleware('permission:crm.opportunities.manage');

    // Backward-compatible alias for the old deals API.
    Route::get('deals', [OpportunityController::class, 'index'])->middleware('permission:crm.opportunities.manage');
    Route::post('deals', [OpportunityController::class, 'store'])->middleware('permission:crm.opportunities.manage');
    Route::get('deals/{id}', [OpportunityController::class, 'show'])->middleware('permission:crm.opportunities.manage');
    Route::match(['put', 'patch'], 'deals/{id}', [OpportunityController::class, 'update'])->middleware('permission:crm.opportunities.manage');
    Route::delete('deals/{id}', [OpportunityController::class, 'destroy'])->middleware('permission:crm.opportunities.manage');

    Route::get('quotations', [QuotationController::class, 'index'])->middleware('permission:crm.quotations.manage');
    Route::post('quotations', [QuotationController::class, 'store'])->middleware('permission:crm.quotations.manage');
    Route::get('quotations/{id}', [QuotationController::class, 'show'])->middleware('permission:crm.quotations.manage');
    Route::post('quotations/{id}/approve', [QuotationController::class, 'approve'])->middleware('permission:crm.quotations.approve');
    Route::post('quotations/{id}/accept', [QuotationController::class, 'accept'])->middleware('permission:crm.quotations.manage');
    Route::post('quotations/{id}/revise', [QuotationController::class, 'revise'])->middleware('permission:crm.quotations.manage');

    Route::get('activities', [ActivityController::class, 'index'])->middleware('permission:crm.activities.manage');
    Route::post('activities', [ActivityController::class, 'store'])->middleware('permission:crm.activities.manage');
    Route::post('activities/{id}/complete', [ActivityController::class, 'complete'])->middleware('permission:crm.activities.manage');

    Route::get('customers/{id}/timeline', [TimelineController::class, 'show'])->middleware('permission:crm.customers.view');
});
