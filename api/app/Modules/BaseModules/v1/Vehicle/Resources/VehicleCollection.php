<?php

namespace App\Modules\BaseModules\v1\Vehicle\Resources;

use App\Http\Resources\SuccessCollection;

class VehicleCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VehicleResource::collection($resource),
            $message ?? 'Vehicle records fetched successfully'
        );
    }
}
