<?php

namespace App\Modules\TransactionModules\v1\ERP\Facades;

use App\Modules\TransactionModules\v1\ERP\Services\CustomerService;
use Illuminate\Support\Facades\Facade;

class CustomerFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CustomerService::class;
    }
}
