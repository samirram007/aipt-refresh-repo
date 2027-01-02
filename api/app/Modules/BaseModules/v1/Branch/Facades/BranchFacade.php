<?php

namespace App\Modules\BaseModules\v1\Branch\Facades;

use App\Modules\BaseModules\v1\Branch\Contracts\BranchServiceInterface;
use Illuminate\Support\Facades\Facade;

class BranchFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BranchServiceInterface::class;
    }
}
