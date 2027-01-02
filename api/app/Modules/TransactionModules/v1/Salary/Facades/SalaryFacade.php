<?php

namespace App\Modules\TransactionModules\v1\Salary\Facades;

use App\Modules\TransactionModules\v1\Salary\Contracts\SalaryServiceInterface;
use Illuminate\Support\Facades\Facade;

class SalaryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SalaryServiceInterface::class;
    }
}
