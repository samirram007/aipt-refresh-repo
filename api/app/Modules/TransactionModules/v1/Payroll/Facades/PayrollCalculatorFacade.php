<?php

namespace App\Modules\TransactionModules\v1\Payroll\Facades;

use App\Modules\TransactionModules\v1\Payroll\Services\PayrollCalculatorService;
use Illuminate\Support\Facades\Facade;

class PayrollCalculatorFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PayrollCalculatorService::class;
    }
}
