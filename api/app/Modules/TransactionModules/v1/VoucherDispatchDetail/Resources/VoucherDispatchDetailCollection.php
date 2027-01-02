<?php

namespace App\Modules\TransactionModules\v1\VoucherDispatchDetail\Resources;

use App\Http\Resources\SuccessCollection;

class VoucherDispatchDetailCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VoucherDispatchDetailResource::collection($resource),
            $message ?? 'VoucherDispatchDetail records fetched successfully'
        );
    }
}
