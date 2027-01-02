<?php

namespace App\Modules\BaseModules\v1\Vendor\Resources;

use App\Http\Resources\SuccessCollection;

class VendorCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VendorResource::collection($resource),
            $message ?? 'Vendor records fetched successfully'
        );
    }
}
