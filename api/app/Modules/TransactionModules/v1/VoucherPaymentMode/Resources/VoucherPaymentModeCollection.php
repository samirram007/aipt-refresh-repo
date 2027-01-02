<?php

namespace App\Modules\TransactionModules\v1\VoucherPaymentMode\Resources;

use App\Http\Resources\SuccessCollection;

class VoucherPaymentModeCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VoucherPaymentModeResource::collection($resource),
            $message ?? 'VoucherPaymentMode records fetched successfully'
        );
    }
}
