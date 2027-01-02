<?php

namespace App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Providers;

use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Contracts\StockJournalStorageUnitEntryRepositoryInterface;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Contracts\StockJournalStorageUnitEntryServiceInterface;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Repositories\StockJournalStorageUnitEntryRepository;
use App\Modules\TransactionModules\v1\StockJournalStorageUnitEntry\Services\StockJournalStorageUnitEntryService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockJournalStorageUnitEntryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockJournalStorageUnitEntryServiceInterface::class, StockJournalStorageUnitEntryService::class);
        $this->app->bind(StockJournalStorageUnitEntryRepositoryInterface::class, StockJournalStorageUnitEntryRepository::class);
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
