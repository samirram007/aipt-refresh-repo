<?php

namespace App\Modules\CentralModule\v1\Company\Providers;

use App\Modules\CentralModule\v1\Company\Contracts\CompanyServiceInterface;
use App\Modules\CentralModule\v1\Company\Services\CompanyService;
use Illuminate\Support\ServiceProvider;

class CompanyServiceProvider extends ServiceProvider
{
    /**
     * The Company module owns the company models. Company CRUD lives in the
     * platform admin API, so this provider has no routes of its own.
     */
    public function boot(): void {
        $this->app->bind(CompanyServiceInterface::class, CompanyService::class);
    }
}
