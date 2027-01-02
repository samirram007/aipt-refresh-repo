<?php

namespace App\Modules\BaseModules\v1\StockItemSerial\Resources;

use App\Http\Resources\SuccessCollection;

class StockItemSerialCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockItemSerialResource::collection($resource),
            $message ?? 'StockItemSerial records fetched successfully'
        );
    }
}
