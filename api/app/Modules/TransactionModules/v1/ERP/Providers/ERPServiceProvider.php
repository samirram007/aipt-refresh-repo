<?php

namespace App\Modules\TransactionModules\v1\ERP\Providers;

use App\Modules\TransactionModules\v1\ERP\Contracts\ERPRepositoryInterface;
use App\Modules\TransactionModules\v1\ERP\Contracts\ERPServiceInterface;
use App\Modules\TransactionModules\v1\ERP\Repositories\ERPRepository;
use App\Modules\TransactionModules\v1\ERP\Services\ProductService;
use Illuminate\Support\ServiceProvider;

class ERPServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ERPServiceInterface::class, ProductService::class);
        $this->app->bind(ERPRepositoryInterface::class, ERPRepository::class);
    }

    public function boot(): void {}
}
