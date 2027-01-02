<?php

namespace App\Modules\BaseModules\v1\Grade\Resources;

use App\Http\Resources\SuccessCollection;

class GradeCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            GradeResource::collection($resource),
            $message ?? 'Grade records fetched successfully'
        );
    }
}
