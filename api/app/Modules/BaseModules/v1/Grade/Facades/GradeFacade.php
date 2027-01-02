<?php

namespace App\Modules\BaseModules\v1\Grade\Facades;

use App\Modules\BaseModules\v1\Grade\Contracts\GradeServiceInterface;
use Illuminate\Support\Facades\Facade;

class GradeFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return GradeServiceInterface::class;
    }
}
