<?php

namespace App\Modules\BaseModules\v1\Grade\Facades;

use App\Modules\BaseModules\v1\Grade\Contracts\GradeRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class GradeRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GradeRepositoryInterface::class;
    }
}
