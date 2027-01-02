<?php

namespace App\Modules\BaseModules\v1\DayBook\Resources;

use App\Http\Resources\SuccessCollection;

class DayBookCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DayBookResource::collection($resource),
            $message ?? 'DayBook records fetched successfully'
        );
    }
}
