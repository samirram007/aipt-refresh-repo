<?php

namespace App\Modules\BaseModules\v1\StockCategory\Resources;

use App\Http\Resources\SuccessCollection;

class StockCategoryCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StockCategoryResource::collection($resource),
            $message ?? 'StockCategory records fetched successfully'
        );
    }
}
