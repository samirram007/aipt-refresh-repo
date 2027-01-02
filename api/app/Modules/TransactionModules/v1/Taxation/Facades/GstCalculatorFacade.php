<?php

namespace App\Modules\TransactionModules\v1\Taxation\Facades;

use App\Modules\TransactionModules\v1\Taxation\Services\GstCalculatorService;
use Illuminate\Support\Facades\Facade;

class GstCalculatorFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GstCalculatorService::class;
    }
}
