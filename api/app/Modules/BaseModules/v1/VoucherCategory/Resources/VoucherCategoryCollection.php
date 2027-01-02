<?php

namespace App\Modules\BaseModules\v1\VoucherCategory\Resources;

use App\Http\Resources\SuccessCollection;

class VoucherCategoryCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VoucherCategoryResource::collection($resource),
            $message ?? 'VoucherCategory records fetched successfully'
        );
    }
}
