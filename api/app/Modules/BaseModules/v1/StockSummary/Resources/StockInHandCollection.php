<?php

namespace App\Modules\BaseModules\v1\StockSummary\Resources;

use App\Http\Resources\SuccessCollection;

class StockInHandCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockInHandResource::collection($resource),
            $message ?? 'StockInHand records fetched successfully'
        );
    }
}
