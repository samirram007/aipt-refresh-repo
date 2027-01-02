<?php

namespace App\Modules\TransactionModules\v1\ReceiptVoucher\Resources;

use App\Http\Resources\SuccessCollection;

class ReceiptVoucherCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            ReceiptVoucherResource::collection($resource),
            $message ?? 'ReceiptVoucher records fetched successfully'
        );
    }
}
