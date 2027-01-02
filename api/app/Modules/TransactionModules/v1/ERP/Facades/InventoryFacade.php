<?php

namespace App\Modules\TransactionModules\v1\ERP\Facades;

use App\Modules\TransactionModules\v1\ERP\Services\InventoryService;
use Illuminate\Support\Facades\Facade;

class InventoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return InventoryService::class;
    }
}
