<?php

namespace App\Modules\TransactionModules\v1\VoucherParty\Resources;

use App\Http\Resources\SuccessCollection;

class VoucherPartyCollection extends SuccessCollection
{
    public function __construct($resource, ?string $message = null)
    {
        parent::__construct(
            VoucherPartyResource::collection($resource),
            $message ?? 'VoucherParty records fetched successfully'
        );
    }
}
