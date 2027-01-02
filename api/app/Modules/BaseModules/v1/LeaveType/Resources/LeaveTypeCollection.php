<?php

namespace App\Modules\BaseModules\v1\LeaveType\Resources;

use App\Http\Resources\SuccessCollection;

class LeaveTypeCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            LeaveTypeResource::collection($resource),
            $message ?? 'LeaveType records fetched successfully'
        );
    }
}
