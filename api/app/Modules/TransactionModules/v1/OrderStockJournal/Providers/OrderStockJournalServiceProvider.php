<?php

namespace App\Modules\TransactionModules\v1\OrderStockJournal\Providers;

use App\Modules\TransactionModules\v1\OrderStockJournal\Contracts\OrderStockJournalRepositoryInterface;
use App\Modules\TransactionModules\v1\OrderStockJournal\Contracts\OrderStockJournalServiceInterface;
use App\Modules\TransactionModules\v1\OrderStockJournal\Repositories\OrderStockJournalRepository;
use App\Modules\TransactionModules\v1\OrderStockJournal\Services\OrderStockJournalService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class OrderStockJournalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrderStockJournalServiceInterface::class, OrderStockJournalService::class);
        $this->app->bind(OrderStockJournalRepositoryInterface::class, OrderStockJournalRepository::class);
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
