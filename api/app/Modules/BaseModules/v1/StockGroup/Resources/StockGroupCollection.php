<?php

namespace App\Modules\BaseModules\v1\StockGroup\Resources;

use App\Http\Resources\SuccessCollection;

class StockGroupCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockGroupResource::collection($resource),
            $message ?? 'StockGroup records fetched successfully'
        );
    }
}
