<?php

namespace App\Modules\BaseModules\v1\Auth\Providers;

use App\Modules\BaseModules\v1\Auth\Contracts\AuthInterface;
use App\Modules\BaseModules\v1\Auth\Contracts\AuthRepositoryInterface;
use App\Modules\BaseModules\v1\Auth\Contracts\AuthServiceInterface;
use App\Modules\BaseModules\v1\Auth\Repositories\AuthRepository;
use App\Modules\BaseModules\v1\Auth\Services\AuthService;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            AuthInterface::class,
            AuthService::class
        );
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(AuthRepositoryInterface::class, AuthRepository::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
    }
}
