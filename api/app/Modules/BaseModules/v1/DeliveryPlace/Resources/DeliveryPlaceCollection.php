<?php

namespace App\Modules\BaseModules\v1\DeliveryPlace\Resources;

use App\Http\Resources\SuccessCollection;

class DeliveryPlaceCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DeliveryPlaceResource::collection($resource),
            $message ?? 'DeliveryPlace records fetched successfully'
        );
    }
}
