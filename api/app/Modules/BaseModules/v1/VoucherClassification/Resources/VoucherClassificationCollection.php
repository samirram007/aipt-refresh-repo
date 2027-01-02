<?php

namespace App\Modules\BaseModules\v1\VoucherClassification\Resources;

use App\Http\Resources\SuccessCollection;

class VoucherClassificationCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VoucherClassificationResource::collection($resource),
            $message ?? 'VoucherClassification records fetched successfully'
        );
    }
}
