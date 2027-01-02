<?php

namespace App\Modules\TransactionModules\v1\Payroll\Facades;

use App\Modules\TransactionModules\v1\Payroll\Services\PayrollRunService;
use Illuminate\Support\Facades\Facade;

class PayrollRunFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return PayrollRunService::class;
    }
}
