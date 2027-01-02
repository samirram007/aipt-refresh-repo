<?php

namespace App\Modules\BaseModules\v1\AppMaintenance\Resources;

use App\Http\Resources\SuccessCollection;

class AppMaintenanceCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            AppMaintenanceResource::collection($resource),
            $message ?? 'AppMaintenance records fetched successfully'
        );
    }
}
