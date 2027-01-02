<?php

namespace App\Modules\BaseModules\v1\CostAllocationRule\Facades;

use App\Modules\BaseModules\v1\CostAllocationRule\Contracts\CostAllocationRuleRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class CostAllocationRuleRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return CostAllocationRuleRepositoryInterface::class;
    }
}
