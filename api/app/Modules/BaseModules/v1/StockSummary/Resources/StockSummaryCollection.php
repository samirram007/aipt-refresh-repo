<?php

namespace App\Modules\BaseModules\v1\StockSummary\Resources;

use App\Http\Resources\SuccessCollection;

class StockSummaryCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockSummaryResource::collection($resource),
            $message ?? 'StockSummary records fetched successfully'
        );
    }
}
