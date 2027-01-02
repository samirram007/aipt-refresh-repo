<?php

namespace App\Modules\BaseModules\v1\Post\Providers;

use App\Modules\BaseModules\v1\Post\Contracts\PostRepositoryInterface;
use App\Modules\BaseModules\v1\Post\Contracts\PostServiceInterface;
use App\Modules\BaseModules\v1\Post\Repositories\PostRepository;
use App\Modules\BaseModules\v1\Post\Services\PostService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class PostServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PostServiceInterface::class, PostService::class);
        $this->app->bind(PostRepositoryInterface::class, PostRepository::class);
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
