<?php

namespace App\Modules\TransactionModules\v1\Salary\Facades;

use App\Modules\TransactionModules\v1\Salary\Contracts\SalaryRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class SalaryRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SalaryRepositoryInterface::class;
    }
}
