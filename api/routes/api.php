<?php

use App\Http\Controllers\DocsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API v1 Routes
|--------------------------------------------------------------------------
|
| Module routes are loaded by each module's service provider.
| API documentation:
| - GET /api/docs              Swagger UI page
| - GET /api/docs/openapi.json OpenAPI 3.0 document
*/

Route::get('docs', [DocsController::class, 'ui']);
Route::get('docs/openapi.json', [DocsController::class, 'spec']);
