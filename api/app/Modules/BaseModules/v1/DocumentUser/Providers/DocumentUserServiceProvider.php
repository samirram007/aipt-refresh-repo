<?php

namespace App\Modules\BaseModules\v1\DocumentUser\Providers;

use App\Modules\BaseModules\v1\DocumentUser\Contracts\DocumentUserRepositoryInterface;
use App\Modules\BaseModules\v1\DocumentUser\Contracts\DocumentUserServiceInterface;
use App\Modules\BaseModules\v1\DocumentUser\Repositories\DocumentUserRepository;
use App\Modules\BaseModules\v1\DocumentUser\Services\DocumentUserService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DocumentUserServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(DocumentUserServiceInterface::class, DocumentUserService::class);
        $this->app->bind(DocumentUserRepositoryInterface::class, DocumentUserRepository::class);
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
