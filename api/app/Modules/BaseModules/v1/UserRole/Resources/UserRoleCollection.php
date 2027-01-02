<?php

namespace App\Modules\BaseModules\v1\UserRole\Resources;

use App\Http\Resources\SuccessCollection;

class UserRoleCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            UserRoleResource::collection($resource),
            $message ?? 'UserRole records fetched successfully'
        );
    }
}
