<?php

namespace App\Modules\BaseModules\v1\Designation\Facades;

use App\Modules\BaseModules\v1\Designation\Contracts\DesignationServiceInterface;
use Illuminate\Support\Facades\Facade;

class DesignationFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DesignationServiceInterface::class;
    }
}
