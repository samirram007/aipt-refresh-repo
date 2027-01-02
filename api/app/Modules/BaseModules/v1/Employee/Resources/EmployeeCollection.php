<?php

namespace App\Modules\BaseModules\v1\Employee\Resources;

use App\Http\Resources\SuccessCollection;

class EmployeeCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            EmployeeResource::collection($resource),
            $message ?? 'Employee records fetched successfully'
        );
    }
}
