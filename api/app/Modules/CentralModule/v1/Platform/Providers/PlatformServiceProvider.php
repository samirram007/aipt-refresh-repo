<?php

namespace App\Modules\CentralModule\v1\Platform\Providers;

use App\Modules\CentralModule\v1\Platform\Contracts\PlatformCompanyServiceInterface;
use App\Modules\CentralModule\v1\Platform\Contracts\PlatformUserAuthServiceInterface;
use App\Modules\CentralModule\v1\Platform\Contracts\PlatformUserServiceInterface;
use App\Modules\CentralModule\v1\Platform\Services\PlatformCompanyService;
use App\Modules\CentralModule\v1\Platform\Services\PlatformUserAuthService;
use App\Modules\CentralModule\v1\Platform\Services\PlatformUserService;
use Illuminate\Support\ServiceProvider;

class PlatformServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(PlatformCompanyServiceInterface::class, PlatformCompanyService::class);
        $this->app->bind(PlatformUserAuthServiceInterface::class, PlatformUserAuthService::class);
        $this->app->bind(PlatformUserServiceInterface::class, PlatformUserService::class);
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
    }
}
