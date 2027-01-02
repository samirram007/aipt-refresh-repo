<?php

namespace App\Modules\BaseModules\v1\Role\Resources;

use App\Http\Resources\SuccessCollection;

class RoleCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            RoleResource::collection($resource),
            $message ?? 'Role records fetched successfully'
        );
    }
}
