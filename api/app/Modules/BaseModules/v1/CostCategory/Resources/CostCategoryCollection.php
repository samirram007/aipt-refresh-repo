<?php

namespace App\Modules\BaseModules\v1\CostCategory\Resources;

use App\Http\Resources\SuccessCollection;

class CostCategoryCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            CostCategoryResource::collection($resource),
            $message ?? 'CostCategory records fetched successfully'
        );
    }
}
