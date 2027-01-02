<?php

namespace App\Modules\BaseModules\v1\Customer\Resources;

use App\Http\Resources\SuccessCollection;

class CustomerCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            CustomerResource::collection($resource),
            $message ?? 'Customer records fetched successfully'
        );
    }
}
