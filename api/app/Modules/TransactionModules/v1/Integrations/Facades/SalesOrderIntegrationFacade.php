<?php

namespace App\Modules\TransactionModules\v1\Integrations\Facades;

use App\Modules\TransactionModules\v1\Integrations\Contracts\SalesOrderIntegrationInterface;
use Illuminate\Support\Facades\Facade;

class SalesOrderIntegrationFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SalesOrderIntegrationInterface::class;
    }
}
