<?php

namespace App\Modules\TransactionModules\v1\Integrations\Providers;

use App\Modules\TransactionModules\v1\Integrations\Contracts\CustomerIntegrationInterface;
use App\Modules\TransactionModules\v1\Integrations\Contracts\DeliveryIntegrationInterface;
use App\Modules\TransactionModules\v1\Integrations\Contracts\InventoryIntegrationInterface;
use App\Modules\TransactionModules\v1\Integrations\Contracts\InvoiceIntegrationInterface;
use App\Modules\TransactionModules\v1\Integrations\Contracts\PaymentIntegrationInterface;
use App\Modules\TransactionModules\v1\Integrations\Contracts\SalesOrderIntegrationInterface;
use App\Modules\TransactionModules\v1\Integrations\Events\EventBus;
use App\Modules\TransactionModules\v1\Integrations\External\CustomerIntegration;
use App\Modules\TransactionModules\v1\Integrations\External\DeliveryIntegration;
use App\Modules\TransactionModules\v1\Integrations\External\InventoryIntegration;
use App\Modules\TransactionModules\v1\Integrations\External\InvoiceIntegration;
use App\Modules\TransactionModules\v1\Integrations\External\PaymentIntegration;
use App\Modules\TransactionModules\v1\Integrations\External\SalesOrderIntegration;
use Illuminate\Support\ServiceProvider;

class IntegrationServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(CustomerIntegrationInterface::class, CustomerIntegration::class);
        $this->app->bind(SalesOrderIntegrationInterface::class, SalesOrderIntegration::class);
        $this->app->bind(InvoiceIntegrationInterface::class, InvoiceIntegration::class);
        $this->app->bind(PaymentIntegrationInterface::class, PaymentIntegration::class);
        $this->app->bind(InventoryIntegrationInterface::class, InventoryIntegration::class);
        $this->app->bind(DeliveryIntegrationInterface::class, DeliveryIntegration::class);

        $this->app->singleton(EventBus::class, function () {
            return new EventBus;
        });
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
    }
}
