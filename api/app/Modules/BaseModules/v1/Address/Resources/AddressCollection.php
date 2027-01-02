<?php

namespace App\Modules\BaseModules\v1\Address\Resources;

use App\Http\Resources\SuccessCollection;

class AddressCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            AddressResource::collection($resource),
            $message ?? 'Address records fetched successfully'
        );
    }
}
