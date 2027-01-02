<?php

namespace App\Modules\BaseModules\v1\StockUnit\Resources;

use App\Http\Resources\SuccessCollection;

class StockUnitCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockUnitResource::collection($resource),
            $message ?? 'StockUnit records fetched successfully'
        );
    }
}
