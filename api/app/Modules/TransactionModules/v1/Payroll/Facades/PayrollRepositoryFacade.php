<?php

namespace App\Modules\TransactionModules\v1\Payroll\Facades;

use App\Modules\TransactionModules\v1\Payroll\Contracts\PayrollRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class PayrollRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PayrollRepositoryInterface::class;
    }
}
