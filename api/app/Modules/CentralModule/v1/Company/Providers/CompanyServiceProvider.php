<?php

namespace App\Modules\CentralModule\v1\Company\Providers;

use App\Modules\CentralModule\v1\Company\Contracts\CompanyServiceInterface;
use App\Modules\CentralModule\v1\Company\Services\CompanyService;
use Illuminate\Support\ServiceProvider;

class CompanyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CompanyServiceInterface::class, CompanyService::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
    }
}
