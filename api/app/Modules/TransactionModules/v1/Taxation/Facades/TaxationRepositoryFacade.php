<?php

namespace App\Modules\TransactionModules\v1\Taxation\Facades;

use App\Modules\TransactionModules\v1\Taxation\Contracts\TaxationRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class TaxationRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TaxationRepositoryInterface::class;
    }
}
