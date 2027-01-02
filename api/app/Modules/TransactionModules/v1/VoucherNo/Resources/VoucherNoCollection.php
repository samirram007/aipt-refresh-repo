<?php

namespace App\Modules\TransactionModules\v1\VoucherNo\Resources;

use App\Http\Resources\SuccessCollection;

class VoucherNoCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VoucherNoResource::collection($resource),
            $message ?? 'VoucherNo records fetched successfully'
        );
    }
}
