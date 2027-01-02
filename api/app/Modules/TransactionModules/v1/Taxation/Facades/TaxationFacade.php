<?php

namespace App\Modules\TransactionModules\v1\Taxation\Facades;

use App\Modules\TransactionModules\v1\Taxation\Contracts\TaxationServiceInterface;
use Illuminate\Support\Facades\Facade;

class TaxationFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TaxationServiceInterface::class;
    }
}
