<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Resources;

use App\Http\Resources\SuccessCollection;

class AccountGroupCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            AccountGroupResource::collection($resource),
            $message ?? 'AccountGroup records fetched successfully'
        );
    }
}
