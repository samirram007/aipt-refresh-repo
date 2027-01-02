<?php

namespace App\Modules\BaseModules\v1\Transporter\Facades;

use App\Modules\BaseModules\v1\Transporter\Contracts\TransporterServiceInterface;
use Illuminate\Support\Facades\Facade;

class TransporterFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return TransporterServiceInterface::class;
    }
}
