<?php

namespace App\Modules\BaseModules\v1\DeliveryRoute\Resources;

use App\Http\Resources\SuccessCollection;

class DeliveryRouteCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DeliveryRouteResource::collection($resource),
            $message ?? 'DeliveryRoute records fetched successfully'
        );
    }
}
