<?php

namespace App\Modules\BaseModules\v1\Department\Resources;

use App\Http\Resources\SuccessCollection;

class DepartmentCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DepartmentResource::collection($resource),
            $message ?? 'Department records fetched successfully'
        );
    }
}
