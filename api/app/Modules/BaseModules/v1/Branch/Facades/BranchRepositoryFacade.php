<?php

namespace App\Modules\BaseModules\v1\Branch\Facades;

use App\Modules\BaseModules\v1\Branch\Contracts\BranchRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class BranchRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return BranchRepositoryInterface::class;
    }
}
