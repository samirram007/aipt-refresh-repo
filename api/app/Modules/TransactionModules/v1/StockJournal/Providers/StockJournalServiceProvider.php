<?php

namespace App\Modules\TransactionModules\v1\StockJournal\Providers;

use App\Modules\TransactionModules\v1\StockJournal\Contracts\StockJournalRepositoryInterface;
use App\Modules\TransactionModules\v1\StockJournal\Contracts\StockJournalServiceInterface;
use App\Modules\TransactionModules\v1\StockJournal\Repositories\StockJournalRepository;
use App\Modules\TransactionModules\v1\StockJournal\Services\StockJournalService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class StockJournalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(StockJournalServiceInterface::class, StockJournalService::class);
        $this->app->bind(StockJournalRepositoryInterface::class, StockJournalRepository::class);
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
