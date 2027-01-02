<?php

namespace App\Modules\TransactionModules\v1\Distribution\Facades;

use App\Modules\TransactionModules\v1\Distribution\Services\FulfillmentService;
use Illuminate\Support\Facades\Facade;

class FulfillmentFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return FulfillmentService::class;
    }
}
