<?php

namespace App\Modules\BaseModules\v1\SalaryStructure\Facades;

use App\Modules\BaseModules\v1\SalaryStructure\Contracts\SalaryStructureRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class SalaryStructureRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SalaryStructureRepositoryInterface::class;
    }
}
