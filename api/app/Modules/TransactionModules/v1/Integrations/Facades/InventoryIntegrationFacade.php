<?php

namespace App\Modules\TransactionModules\v1\Integrations\Facades;

use App\Modules\TransactionModules\v1\Integrations\Contracts\InventoryIntegrationInterface;
use Illuminate\Support\Facades\Facade;

class InventoryIntegrationFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return InventoryIntegrationInterface::class;
    }
}
