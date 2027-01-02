<?php

namespace App\Modules\TransactionModules\v1\ERP\Facades;

use App\Modules\TransactionModules\v1\ERP\Services\DeliveryService;
use Illuminate\Support\Facades\Facade;

class DeliveryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DeliveryService::class;
    }
}
