<?php

namespace App\Modules\TransactionModules\v1\VoucherReference\Resources;

use App\Http\Resources\SuccessCollection;

class VoucherReferenceCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VoucherReferenceResource::collection($resource),
            $message ?? 'VoucherReference records fetched successfully'
        );
    }
}
