<?php

namespace App\Modules\BaseModules\v1\Supplier\Resources;

use App\Http\Resources\SuccessCollection;

class SupplierCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            SupplierResource::collection($resource),
            $message ?? 'Supplier records fetched successfully'
        );
    }
}
