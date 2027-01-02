<?php

namespace App\Modules\TransactionModules\v1\Payroll\Facades;

use App\Modules\TransactionModules\v1\Payroll\Contracts\PayrollServiceInterface;
use Illuminate\Support\Facades\Facade;

class PayrollFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PayrollServiceInterface::class;
    }
}
