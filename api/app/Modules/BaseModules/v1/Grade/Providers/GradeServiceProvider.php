<?php

namespace App\Modules\BaseModules\v1\Grade\Providers;

use App\Modules\BaseModules\v1\Grade\Contracts\GradeRepositoryInterface;
use App\Modules\BaseModules\v1\Grade\Contracts\GradeServiceInterface;
use App\Modules\BaseModules\v1\Grade\Repositories\GradeRepository;
use App\Modules\BaseModules\v1\Grade\Services\GradeService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class GradeServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(GradeServiceInterface::class, GradeService::class);
        $this->app->bind(GradeRepositoryInterface::class, GradeRepository::class);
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
