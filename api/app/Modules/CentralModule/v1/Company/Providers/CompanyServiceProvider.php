<?php

namespace App\Modules\CentralModule\v1\Company\Providers;

use Illuminate\Support\ServiceProvider;

class CompanyServiceProvider extends ServiceProvider
{
    /**
     * The Company module owns the company models. Company CRUD lives in the
     * platform admin API, so this provider has no routes of its own.
     */
    public function boot(): void {}
}
