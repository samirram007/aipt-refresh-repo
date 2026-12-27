<?php

namespace App\Modules\TenantModules\v1\Document\Providers;

use App\Modules\TenantModules\v1\Document\Contracts\DocumentServiceInterface;
use App\Modules\TenantModules\v1\Document\Services\DocumentService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DocumentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DocumentServiceInterface::class, DocumentService::class);
    }

    public function boot(): void
    {
        $this->loadRoutes();
        $this->loadMigrations();
    }

    private function loadRoutes(): void
    {
        Route::middleware('api')
            ->prefix('api/v1')
            ->group(__DIR__.'/../Routes/api.php');
    }

    private function loadMigrations(): void {}
}
