<?php

namespace App\Modules\BaseModules\v1\StockItemBrand\Resources;

use App\Http\Resources\SuccessCollection;

class StockItemBrandCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockItemBrandResource::collection($resource),
            $message ?? 'StockItemBrand records fetched successfully'
        );
    }
}
