<?php

namespace App\Modules\BaseModules\v1\StockItem\Resources;

use App\Http\Resources\SuccessCollection;

class StockItemCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockItemResource::collection($resource),
            $message ?? 'StockItem records fetched successfully'
        );
    }
}
