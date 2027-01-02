<?php

namespace App\Modules\BaseModules\v1\Agent\Providers;

use App\Modules\BaseModules\v1\Agent\Contracts\AgentRepositoryInterface;
use App\Modules\BaseModules\v1\Agent\Contracts\AgentServiceInterface;
use App\Modules\BaseModules\v1\Agent\Repositories\AgentRepository;
use App\Modules\BaseModules\v1\Agent\Services\AgentService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AgentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(AgentServiceInterface::class, AgentService::class);
        $this->app->bind(AgentRepositoryInterface::class, AgentRepository::class);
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
