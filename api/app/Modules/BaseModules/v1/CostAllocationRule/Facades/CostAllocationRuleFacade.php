<?php

namespace App\Modules\BaseModules\v1\CostAllocationRule\Facades;

use App\Modules\BaseModules\v1\CostAllocationRule\Contracts\CostAllocationRuleServiceInterface;
use Illuminate\Support\Facades\Facade;

class CostAllocationRuleFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CostAllocationRuleServiceInterface::class;
    }
}
