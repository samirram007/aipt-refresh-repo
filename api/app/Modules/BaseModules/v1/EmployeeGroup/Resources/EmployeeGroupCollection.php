<?php

namespace App\Modules\BaseModules\v1\EmployeeGroup\Resources;

use App\Http\Resources\SuccessCollection;

class EmployeeGroupCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            EmployeeGroupResource::collection($resource),
            $message ?? 'EmployeeGroup records fetched successfully'
        );
    }
}
