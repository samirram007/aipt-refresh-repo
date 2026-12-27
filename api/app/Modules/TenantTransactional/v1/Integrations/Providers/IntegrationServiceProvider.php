<?php

namespace App\Modules\TenantTransactional\v1\Integrations\Providers;

use App\Modules\TenantTransactional\v1\Integrations\Contracts\CustomerIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\DeliveryIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\InventoryIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\InvoiceIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\PaymentIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\Contracts\SalesOrderIntegrationInterface;
use App\Modules\TenantTransactional\v1\Integrations\CRMERP\CustomerIntegration;
use App\Modules\TenantTransactional\v1\Integrations\CRMERP\DeliveryIntegration;
use App\Modules\TenantTransactional\v1\Integrations\CRMERP\InventoryIntegration;
use App\Modules\TenantTransactional\v1\Integrations\CRMERP\InvoiceIntegration;
use App\Modules\TenantTransactional\v1\Integrations\CRMERP\PaymentIntegration;
use App\Modules\TenantTransactional\v1\Integrations\CRMERP\SalesOrderIntegration;
use App\Modules\TenantTransactional\v1\Integrations\Events\CrmEventConsumer;
use App\Modules\TenantTransactional\v1\Integrations\Events\EventBus;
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
            $bus = new EventBus;
            $consumer = new CrmEventConsumer;
            $bus->listen('customer.*', $consumer);
            $bus->listen('sales_order.*', $consumer);
            $bus->listen('invoice.*', $consumer);
            $bus->listen('payment.*', $consumer);
            $bus->listen('inventory.*', $consumer);
            $bus->listen('delivery.*', $consumer);

            return $bus;
        });
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../Routes/api.php');
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');
    }
}
