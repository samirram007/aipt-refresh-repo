<?php

namespace App\Modules\BaseModules\v1\LeaveType\Facades;

use App\Modules\BaseModules\v1\LeaveType\Contracts\LeaveTypeServiceInterface;
use Illuminate\Support\Facades\Facade;

class LeaveTypeFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return LeaveTypeServiceInterface::class;
    }
}
