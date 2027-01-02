<?php

namespace App\Modules\BaseModules\v1\StockItemBatch\Resources;

use App\Http\Resources\SuccessCollection;

class StockItemBatchCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockItemBatchResource::collection($resource),
            $message ?? 'StockItemBatch records fetched successfully'
        );
    }
}
