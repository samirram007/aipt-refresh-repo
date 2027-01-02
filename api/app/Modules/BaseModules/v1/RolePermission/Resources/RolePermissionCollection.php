<?php

namespace App\Modules\BaseModules\v1\RolePermission\Resources;

use App\Http\Resources\SuccessCollection;

class RolePermissionCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            RolePermissionResource::collection($resource),
            $message ?? 'RolePermission records fetched successfully'
        );
    }
}
