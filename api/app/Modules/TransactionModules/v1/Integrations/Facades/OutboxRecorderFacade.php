<?php

namespace App\Modules\TransactionModules\v1\Integrations\Facades;

use App\Modules\TransactionModules\v1\Integrations\Events\OutboxRecorder;
use Illuminate\Support\Facades\Facade;

class OutboxRecorderFacade extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return OutboxRecorder::class;
    }
}
