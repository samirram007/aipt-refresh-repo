<?php

namespace App\Modules\TransactionModules\v1\Journal\Providers;

use App\Modules\TransactionModules\v1\Journal\Contracts\JournalRepositoryInterface;
use App\Modules\TransactionModules\v1\Journal\Contracts\JournalServiceInterface;
use App\Modules\TransactionModules\v1\Journal\Repositories\JournalRepository;
use App\Modules\TransactionModules\v1\Journal\Services\JournalService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class JournalServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(JournalServiceInterface::class, JournalService::class);
        $this->app->bind(JournalRepositoryInterface::class, JournalRepository::class);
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
