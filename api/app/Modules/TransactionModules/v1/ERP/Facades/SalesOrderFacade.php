<?php

namespace App\Modules\TransactionModules\v1\ERP\Facades;

use App\Modules\TransactionModules\v1\ERP\Services\SalesOrderService;
use Illuminate\Support\Facades\Facade;

class SalesOrderFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SalesOrderService::class;
    }
}
