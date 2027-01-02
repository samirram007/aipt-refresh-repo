<?php

namespace App\Modules\BaseModules\v1\CostAllocationRule\Resources;

use App\Http\Resources\SuccessCollection;

class CostAllocationRuleCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            CostAllocationRuleResource::collection($resource),
            $message ?? 'CostAllocationRule records fetched successfully'
        );
    }
}
