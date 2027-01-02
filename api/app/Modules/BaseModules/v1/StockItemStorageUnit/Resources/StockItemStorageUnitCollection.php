<?php

namespace App\Modules\BaseModules\v1\StockItemStorageUnit\Resources;

use App\Http\Resources\SuccessCollection;

class StockItemStorageUnitCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockItemStorageUnitResource::collection($resource),
            $message ?? 'StockItemStorageUnit records fetched successfully'
        );
    }
}
