<?php

namespace App\Modules\BaseModules\v1\StorageUnit\Resources;

use App\Http\Resources\SuccessCollection;

class StorageUnitCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            StorageUnitResource::collection($resource),
            $message ?? 'StorageUnit records fetched successfully'
        );
    }
}
