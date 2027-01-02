<?php

namespace App\Modules\BaseModules\v1\AccountNature\Providers;

use App\Modules\BaseModules\v1\AccountNature\Contracts\AccountNatureRepositoryInterface;
use App\Modules\BaseModules\v1\AccountNature\Contracts\AccountNatureServiceInterface;
use App\Modules\BaseModules\v1\AccountNature\Repositories\AccountNatureRepository;
use App\Modules\BaseModules\v1\AccountNature\Services\AccountNatureService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AccountNatureServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AccountNatureServiceInterface::class, AccountNatureService::class);
        $this->app->bind(AccountNatureRepositoryInterface::class, AccountNatureRepository::class);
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
