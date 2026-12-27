<?php

namespace App\Modules\CRMModule\v1\CRM\Providers;

use App\Modules\CRMModule\v1\CRM\Contracts\CRMInterface;
use App\Modules\CRMModule\v1\CRM\Services\CRMService;
use Illuminate\Support\ServiceProvider;

class CRMServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CRMInterface::class,
            CRMService::class
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
    }
}
