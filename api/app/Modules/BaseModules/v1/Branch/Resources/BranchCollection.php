<?php

namespace App\Modules\BaseModules\v1\Branch\Resources;

use App\Http\Resources\SuccessCollection;

class BranchCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            BranchResource::collection($resource),
            $message ?? 'Branch records fetched successfully'
        );
    }
}
