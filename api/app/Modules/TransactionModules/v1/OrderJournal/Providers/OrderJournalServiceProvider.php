<?php

namespace App\Modules\TransactionModules\v1\OrderJournal\Providers;

use App\Modules\TransactionModules\v1\OrderJournal\Contracts\OrderJournalRepositoryInterface;
use App\Modules\TransactionModules\v1\OrderJournal\Contracts\OrderJournalServiceInterface;
use App\Modules\TransactionModules\v1\OrderJournal\Repositories\OrderJournalRepository;
use App\Modules\TransactionModules\v1\OrderJournal\Services\OrderJournalService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class OrderJournalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(OrderJournalServiceInterface::class, OrderJournalService::class);
        $this->app->bind(OrderJournalRepositoryInterface::class, OrderJournalRepository::class);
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
