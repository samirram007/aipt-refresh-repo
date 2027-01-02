<?php

namespace App\Modules\BaseModules\v1\Transporter\Facades;

use App\Modules\BaseModules\v1\Transporter\Contracts\TransporterRepositoryInterface;
use Illuminate\Support\Facades\Facade;

class TransporterRepositoryFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TransporterRepositoryInterface::class;
    }
}
