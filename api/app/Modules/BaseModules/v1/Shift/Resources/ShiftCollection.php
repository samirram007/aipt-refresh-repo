<?php

namespace App\Modules\BaseModules\v1\Shift\Resources;

use App\Http\Resources\SuccessCollection;

class ShiftCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            ShiftResource::collection($resource),
            $message ?? 'Shift records fetched successfully'
        );
    }
}
