<?php

namespace App\Modules\BaseModules\v1\Holiday\Resources;

use App\Http\Resources\SuccessCollection;

class HolidayCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            HolidayResource::collection($resource),
            $message ?? 'Holiday records fetched successfully'
        );
    }
}
