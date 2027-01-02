<?php

namespace App\Modules\BaseModules\v1\StockItemPrice\Resources;

use App\Http\Resources\SuccessCollection;

class StockItemPriceCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockItemPriceResource::collection($resource),
            $message ?? 'StockItemPrice records fetched successfully'
        );
    }
}
