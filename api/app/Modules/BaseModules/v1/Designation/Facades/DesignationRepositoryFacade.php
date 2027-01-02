<?php

namespace App\Modules\BaseModules\v1\Designation\Facades;

use App\Modules\BaseModules\v1\Designation\Contracts\DesignationRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class DesignationRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return DesignationRepositoryInterface::class;
    }
}
