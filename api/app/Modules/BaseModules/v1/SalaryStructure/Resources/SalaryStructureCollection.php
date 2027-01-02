<?php

namespace App\Modules\BaseModules\v1\SalaryStructure\Resources;

use App\Http\Resources\SuccessCollection;

class SalaryStructureCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            SalaryStructureResource::collection($resource),
            $message ?? 'SalaryStructure records fetched successfully'
        );
    }
}
