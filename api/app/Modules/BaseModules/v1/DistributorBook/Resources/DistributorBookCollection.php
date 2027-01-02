<?php

namespace App\Modules\BaseModules\v1\DistributorBook\Resources;

use App\Http\Resources\SuccessCollection;

class DistributorBookCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DistributorBookResource::collection($resource),
            $message ?? 'DistributorBook records fetched successfully'
        );
    }
}
