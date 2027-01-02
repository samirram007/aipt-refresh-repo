<?php

namespace App\Modules\BaseModules\v1\SalaryStructure\Facades;

use App\Modules\BaseModules\v1\SalaryStructure\Contracts\SalaryStructureServiceInterface;
use Illuminate\Support\Facades\Facade;

class SalaryStructureFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SalaryStructureServiceInterface::class;
    }
}
