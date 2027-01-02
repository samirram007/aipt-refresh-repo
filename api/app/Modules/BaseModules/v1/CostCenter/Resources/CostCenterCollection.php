<?php

namespace App\Modules\BaseModules\v1\CostCenter\Resources;

use App\Http\Resources\SuccessCollection;

class CostCenterCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            CostCenterResource::collection($resource),
            $message ?? 'CostCenter records fetched successfully'
        );
    }
}
