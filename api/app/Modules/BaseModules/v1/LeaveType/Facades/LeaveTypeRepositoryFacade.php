<?php

namespace App\Modules\BaseModules\v1\LeaveType\Facades;

use App\Modules\BaseModules\v1\LeaveType\Contracts\LeaveTypeRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class LeaveTypeRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return LeaveTypeRepositoryInterface::class;
    }
}
