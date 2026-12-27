<?php

namespace App\Modules\TenantTransactional\v1\StockJournalEntry\Providers;

use App\Modules\TenantTransactional\v1\StockJournalEntry\Contracts\StockJournalEntryServiceInterface;
use App\Modules\TenantTransactional\v1\StockJournalEntry\Services\StockJournalEntryService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockJournalEntryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockJournalEntryServiceInterface::class, StockJournalEntryService::class);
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
