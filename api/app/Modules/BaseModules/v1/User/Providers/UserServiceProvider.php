<?php

namespace App\Modules\BaseModules\v1\User\Providers;

use App\Modules\BaseModules\v1\User\Contracts\UserRepositoryInterface;
use App\Modules\BaseModules\v1\User\Contracts\UserServiceInterface;
use App\Modules\BaseModules\v1\User\Repositories\UserRepository;
use App\Modules\BaseModules\v1\User\Services\UserService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class UserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(UserServiceInterface::class, UserService::class);
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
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
