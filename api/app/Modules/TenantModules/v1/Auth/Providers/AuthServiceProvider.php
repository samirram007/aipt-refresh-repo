<?php

namespace App\Modules\TenantModules\v1\Auth\Providers;

use App\Modules\TenantModules\v1\Auth\Contracts\AuthInterface;
use App\Modules\TenantModules\v1\Auth\Services\AuthService;
use Illuminate\Support\ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            AuthInterface::class,
            AuthService::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
