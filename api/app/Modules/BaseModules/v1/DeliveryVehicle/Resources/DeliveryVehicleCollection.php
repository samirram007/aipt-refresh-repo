<?php

namespace App\Modules\BaseModules\v1\DeliveryVehicle\Resources;

use App\Http\Resources\SuccessCollection;

class DeliveryVehicleCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DeliveryVehicleResource::collection($resource),
            $message ?? 'DeliveryVehicle records fetched successfully'
        );
    }
}
