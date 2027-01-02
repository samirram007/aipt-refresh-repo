<?php

namespace App\Modules\BaseModules\v1\SalaryComponent\Resources;

use App\Http\Resources\SuccessCollection;

class SalaryComponentCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            SalaryComponentResource::collection($resource),
            $message ?? 'SalaryComponent records fetched successfully'
        );
    }
}
