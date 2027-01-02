<?php

namespace App\Modules\BaseModules\v1\Freight\Resources;

use App\Http\Resources\SuccessCollection;

class FreightCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            FreightResource::collection($resource),
            $message ?? 'Freight records fetched successfully'
        );
    }
}
