<?php

namespace App\Modules\BaseModules\v1\Designation\Resources;

use App\Http\Resources\SuccessCollection;

class DesignationCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            DesignationResource::collection($resource),
            $message ?? 'Designation records fetched successfully'
        );
    }
}
