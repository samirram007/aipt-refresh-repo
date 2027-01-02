<?php

namespace App\Modules\TransactionModules\v1\Integrations\Facades;

use App\Modules\TransactionModules\v1\Integrations\Contracts\PaymentIntegrationInterface;
use Illuminate\Support\Facades\Facade;

class PaymentIntegrationFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PaymentIntegrationInterface::class;
    }
}
