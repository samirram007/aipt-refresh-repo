<?php

namespace App\Modules\TransactionModules\v1\Integrations\Facades;

use App\Modules\TransactionModules\v1\Integrations\Contracts\InvoiceIntegrationInterface;
use Illuminate\Support\Facades\Facade;

class InvoiceIntegrationFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return InvoiceIntegrationInterface::class;
    }
}
