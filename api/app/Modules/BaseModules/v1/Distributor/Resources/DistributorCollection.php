<?php

namespace App\Modules\BaseModules\v1\Distributor\Resources;

use App\Http\Resources\SuccessCollection;

class DistributorCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DistributorResource::collection($resource),
            $message ?? 'Distributor records fetched successfully'
        );
    }
}
