<?php

namespace App\Modules\CentralModule\v1\Language\Providers;

use App\Modules\CentralModule\v1\Language\Contracts\LanguageServiceInterface;
use App\Modules\CentralModule\v1\Language\Services\LanguageService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class LanguageServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(LanguageServiceInterface::class, LanguageService::class);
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
